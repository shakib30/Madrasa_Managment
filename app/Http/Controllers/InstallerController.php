<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Exception;

class InstallerController extends Controller
{
    /**
     * Step 1: Welcome
     */
    public function welcome()
    {
        return view('installer.welcome');
    }

    /**
     * Step 2: Check Requirements
     */
    public function requirements()
    {
        $requirements = [
            'bcmath' => extension_loaded('bcmath'),
            'ctype' => extension_loaded('ctype'),
            'fileinfo' => extension_loaded('fileinfo'),
            'json' => extension_loaded('json'),
            'mbstring' => extension_loaded('mbstring'),
            'openssl' => extension_loaded('openssl'),
            'pdo' => extension_loaded('pdo'),
            'tokenizer' => extension_loaded('tokenizer'),
            'xml' => extension_loaded('xml'),
            'curl' => extension_loaded('curl'),
        ];

        $phpVersionMet = version_compare(phpversion(), '8.1', '>=');
        $allRequirementsMet = $phpVersionMet && !in_array(false, $requirements, true);

        return view('installer.requirements', compact('requirements', 'allRequirementsMet'));
    }

    /**
     * Step 3: Check Permissions
     */
    public function permissions()
    {
        $permissions = [
            'storage/app/' => File::isWritable(storage_path('app')),
            'storage/framework/' => File::isWritable(storage_path('framework')),
            'storage/logs/' => File::isWritable(storage_path('logs')),
            'bootstrap/cache/' => File::isWritable(base_path('bootstrap/cache')),
            '.env' => File::isWritable(base_path('.env')) || File::isWritable(base_path('.env.example')),
        ];

        $allPermissionsGranted = !in_array(false, $permissions, true);

        return view('installer.permissions', compact('permissions', 'allPermissionsGranted'));
    }

    /**
     * Step 4: Database Form
     */
    public function databaseForm()
    {
        return view('installer.database');
    }

    /**
     * Process Database configuration
     */
    public function databaseSave(Request $request)
    {
        $request->validate([
            'app_name' => 'required|string|max:255',
            'db_host' => 'required',
            'db_port' => 'required',
            'db_database' => 'required',
            'db_username' => 'required',
        ]);

        try {
            // First, test connection before writing to .env
            $connection = @mysqli_connect(
                $request->db_host,
                $request->db_username,
                $request->db_password,
                $request->db_database,
                $request->db_port
            );

            if (!$connection) {
                throw new Exception("Could not connect to the database. Please check your credentials.");
            }
            mysqli_close($connection);

            // Update .env file
            // Note: setEnvValue handles copying .env.example to .env natively if .env doesn't exist
            $this->setEnvValue('APP_NAME', $request->app_name);
            $this->setEnvValue('DB_HOST', $request->db_host);
            $this->setEnvValue('DB_PORT', $request->db_port);
            $this->setEnvValue('DB_DATABASE', $request->db_database);
            $this->setEnvValue('DB_USERNAME', $request->db_username);
            $this->setEnvValue('DB_PASSWORD', $request->db_password ?? '');

            // Generate and save APP_KEY if it's missing or empty
            $envFile = base_path('.env');
            $envContent = file_get_contents($envFile);
            if (strpos($envContent, 'APP_KEY=base64:') === false) {
                // Generate a fresh APP_KEY directly
                $key = 'base64:' . base64_encode(random_bytes(32));
                $this->setEnvValue('APP_KEY', $key);

                // Update current config so subsequent Artisan commands in this request don't fail
                config(['app.key' => $key]);
            }

            // Set dynamic APP_URL based on current request (url('/') captures subdirectories safely)
            $this->setEnvValue('APP_URL', rtrim(url('/'), '/'));

            // Set DB config dynamically for the current request to run migrations
            config(['database.connections.mysql.host' => $request->db_host]);
            config(['database.connections.mysql.port' => $request->db_port]);
            config(['database.connections.mysql.database' => $request->db_database]);
            config(['database.connections.mysql.username' => $request->db_username]);
            config(['database.connections.mysql.password' => $request->db_password]);
            DB::purge('mysql');

            // Set migration timeout to unlimited just in case
            set_time_limit(0);

            // Run Migrations and Seeders
            // Wipe first to ensure clean state if database had old tables
            Artisan::call('migrate:fresh', [
                '--force' => true,
                '--seed' => true
            ]);

            return redirect()->route('installer.admin');

        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Step 5: Admin Setup Form
     */
    public function adminForm()
    {
        return view('installer.admin');
    }

    /**
     * Process Admin Setup and finalize
     */
    public function adminSave(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:8|confirmed',
        ]);

        try {
            // We assume roles were seeded in the previous step.
            // Find the Super Admin or Admin role.
            $adminRole = DB::table('roles')->where('name', 'Admin')->first();

            // Check if admin user exists, if so update, else create new
            $admin = User::firstOrNew(['email' => $request->email]);
            $admin->name = $request->name;
            $admin->password = Hash::make($request->password);
            $admin->save();

            // Assign role using Spatie (if installed and seeded)
            if ($adminRole && method_exists($admin, 'assignRole')) {
                // Ensure the user doesn't already have it, though assignRole handles this safely usually
                $admin->assignRole('Admin');
            }

            // Automatically create storage symlink so users on shared hosting don't have to run commands
            try {
                if (!File::exists(public_path('storage'))) {
                    Artisan::call('storage:link');
                }
            } catch (Exception $linkError) {
                // Some shared hosts disable symlink() or shell_exec(), we try manual fallback
                try {
                    if (!File::exists(public_path('storage'))) {
                        app('files')->link(storage_path('app/public'), public_path('storage'));
                    }
                } catch (Exception $fallbackError) {
                }
            }

            // Create the installed file to lock the installer
            File::put(storage_path('installed'), 'Installed on ' . date('Y-m-d H:i:s'));

            return redirect()->route('installer.finish');

        } catch (Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Error creating admin: ' . $e->getMessage());
        }
    }

    /**
     * Step 6: Finish
     */
    public function finish()
    {
        // One last check, if user landed here but 'installed' isn't written, write it
        if (!File::exists(storage_path('installed'))) {
            File::put(storage_path('installed'), 'Installed on ' . date('Y-m-d H:i:s'));
        }

        return view('installer.finish');
    }

    /**
     * Environment File Editor Helper
     */
    private function setEnvValue($envKey, $envValue)
    {
        $envFile = base_path('.env');

        if (!File::exists($envFile)) {
            // Copy from example if env doesn't exist
            if (File::exists(base_path('.env.example'))) {
                File::copy(base_path('.env.example'), $envFile);
            } else {
                return false;
            }
        }

        $str = file_get_contents($envFile);

        // Escape space containing values
        if (strpos($envValue, ' ') !== false && strpos($envValue, '"') === false) {
            $envValue = '"' . $envValue . '"';
        }

        $keyPosition = strpos($str, "{$envKey}=");

        if ($keyPosition !== false) {
            $endOfLinePosition = strpos($str, "\n", $keyPosition);
            $oldLine = substr($str, $keyPosition, $endOfLinePosition - $keyPosition);
            // Replace old value
            $str = str_replace($oldLine, "{$envKey}={$envValue}", $str);
        } else {
            // Append if key does not exist
            $str .= "\n{$envKey}={$envValue}\n";
        }

        $str = substr($str, 0, -1) . "\n";
        return file_put_contents($envFile, $str);
    }
}
