<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Artisan;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::getAll();
        $classes = \App\Models\AcademicClass::all();
        return view('admin.settings.index', compact('settings', 'classes'));
    }

    public function update(Request $request)
    {
        $fields = [
            'site_name',
            'site_name_en',
            'address',
            'phone',
            'email',
            'website',
            'current_session',
            'established_year',
            'eiin_no',
            'principal_name',
            'whatsapp_api_url',
            'whatsapp_api_token',
            'smtp_host',
            'smtp_port',
            'smtp_username',
            'smtp_password',
            'smtp_encryption',
            'currency_symbol',
            'timezone',
            'timezone',
            'language',
            // SMS API
            'sms_is_active',
            'sms_api_url',
            'sms_api_key',
            'sms_sender_id',
            // Homepage SEO
            'seo_title',
            'seo_description',
            'seo_keywords',
            // Social links
            'social_facebook',
            'social_youtube',
            'social_whatsapp',
            // Principal/Mohtamim
            'principal_title',
            'principal_message',
            // Homepage JSON content
            'homepage_features',
            'homepage_departments',
            'homepage_faq',
            // Admission Control
            'online_admission_status',
            'online_admission_message',
            'admission_classes', // Array of allowed classes
            'admission_field_father_name',
            'admission_field_mother_name',
            'admission_field_birth_certificate',
            'admission_field_photo',
            'admission_field_previous_school',
            'admission_field_email',
            'admission_custom_fields', // Custom fields array
            'student_custom_fields', // Student Form Builder Fields
            // Staff Recruitment
            'online_staff_recruitment_status',
            'offline_staff_recruitment_status',
            'staff_custom_fields',
            // Exam Settings
            'admission_exam_date',
            'admission_exam_time',
            'admission_exam_venue',
            'admit_card_title',
            'admit_card_instructions',
            'admit_card_footer',
            'bkash_number',
            'nagad_number',
            'rocket_number',
            'admission_fee_active',
            'admission_fee_amount',
            'rocket_number',
            // Backup Settings
            'backup_active',
            'backup_email',
            'backup_frequency', // daily, weekly, monthly, 6months, yearly
            'backup_type', // sql, files, both
            'backup_destinations', // array: email, google_drive, s3
            'backup_google_client_id',
            'backup_google_client_secret',
            'backup_google_refresh_token',
            'backup_google_folder_id',
            'backup_s3_key',
            'backup_s3_secret',
            'backup_s3_region',
            'backup_s3_bucket',
            'backup_s3_endpoint',
        ];

        foreach ($fields as $field) {
            if ($request->has($field)) {
                $value = $request->input($field);
                if (is_array($value)) {
                    if ($field === 'admission_custom_fields' || $field === 'student_custom_fields' || $field === 'staff_custom_fields') {
                        // Re-index array to avoid "object" structure in JSON if keys are missing
                        $value = array_values($value);
                    }
                    $value = json_encode($value);
                }
                Setting::set($field, $value);
            } else {
                // Handle checkboxes that aren't sent when unchecked
                if (
                    in_array($field, [
                        'online_admission_status',
                        'online_staff_recruitment_status',
                        'offline_staff_recruitment_status',
                        'admission_field_father_name',
                        'admission_field_mother_name',
                        'admission_field_birth_certificate',
                        'admission_field_photo',
                        'admission_field_previous_school',
                        'admission_field_email',
                        'admission_fee_active',
                        'backup_active',
                        'sms_is_active'
                    ])
                ) {
                    Setting::set($field, '0');
                }

                // Handle empty array for multiple select
                if (
                    in_array($field, [
                        'admission_classes',
                        'admission_custom_fields',
                        'student_custom_fields',
                        'staff_custom_fields',
                        'backup_destinations'
                    ])
                ) {
                    Setting::set($field, json_encode([]));
                }
            }
        }

        // Handle file uploads
        if ($request->hasFile('site_logo')) {
            $path = $request->file('site_logo')->store('settings', 'public');
            Setting::set('site_logo', $path);
        }

        if ($request->hasFile('site_favicon')) {
            $path = $request->file('site_favicon')->store('settings', 'public');
            Setting::set('site_favicon', $path);
        }

        if ($request->hasFile('principal_signature')) {
            $path = $request->file('principal_signature')->store('settings', 'public');
            Setting::set('principal_signature', $path);
        }

        if ($request->hasFile('principal_photo')) {
            $path = $request->file('principal_photo')->store('settings', 'public');
            Setting::set('principal_photo', $path);
        }

        return redirect()->route('admin.settings.index')->with('success', 'সেটিংস সফলভাবে আপডেট করা হয়েছে।');
    }

    public function backup()
    {
        try {
            $output = new \Symfony\Component\Console\Output\BufferedOutput();
            // Trigger the artisan command we created, force it to run even if disabled in settings
            $exitCode = Artisan::call('backup:run', ['--force' => true], $output);

            $result = $output->fetch();
            \Illuminate\Support\Facades\Log::info("Manual backup via UI. Exit Code: $exitCode. Output: $result");

            if ($exitCode === 0) {
                return back()->with('success', 'অনলাইন ব্যাকআপ সফলভাবে সম্পন্ন হয়েছে। আপনার ইমেইল অথবা ক্লাউড স্টোরেজ চেক করুন।');
            } else {
                // Try to extract a more user-friendly error from the output
                $errorMessage = "ব্যাকআপ ব্যর্থ হয়েছে (Error $exitCode).";
                if (strpos($result, 'Fatal Backup Error:') !== false) {
                    $errorMessage .= " বিস্তারিত: " . explode('Fatal Backup Error:', $result)[1];
                }
                return back()->with('error', $errorMessage)->with('backup_output', $result);
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Backup Controller Exception: " . $e->getMessage());
            return back()->with('error', 'ব্যাকআপ প্রক্রিয়ায় ত্রুটি ঘটেছে: ' . $e->getMessage());
        }
    }

    public function downloadBackup()
    {
        try {
            $backupType = Setting::get('backup_type', 'both');
            $date = now()->format('Y-m-d_H-i-s');
            \Illuminate\Support\Facades\Log::info("Manual download started. Type: $backupType");

            // Generate SQL if needed
            $sqlFile = null;
            if ($backupType === 'sql' || $backupType === 'both') {
                $dbName = env('DB_DATABASE');
                $dbUser = env('DB_USERNAME');
                $dbPass = env('DB_PASSWORD');
                $passwordPart = $dbPass ? "-p\"{$dbPass}\"" : "";
                $sqlFile = storage_path("app/manual-backup-{$date}.sql");

                \Illuminate\Support\Facades\Log::info("Dumping DB to: $sqlFile");
                $command = "mysqldump -u {$dbUser} {$passwordPart} {$dbName} > \"{$sqlFile}\"";
                exec($command, $output, $returnVar);

                // Fallback for Windows XAMPP
                if ($returnVar !== 0 || !file_exists($sqlFile)) {
                    $command = "C:\\xampp\\mysql\\bin\\mysqldump -u {$dbUser} {$passwordPart} {$dbName} > \"{$sqlFile}\"";
                    exec($command, $output, $returnVar);
                }

                if (file_exists($sqlFile)) {
                    \Illuminate\Support\Facades\Log::info("DB dump successful.");
                } else {
                    \Illuminate\Support\Facades\Log::warning("DB dump failed.");
                }
            }

            // Generate ZIP if needed
            if ($backupType === 'files' || $backupType === 'both') {
                $zipFile = storage_path("app/manual-backup-{$date}.zip");
                \Illuminate\Support\Facades\Log::info("Creating ZIP: $zipFile");
                $zip = new \ZipArchive();

                if ($zip->open($zipFile, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === TRUE) {
                    if ($sqlFile && file_exists($sqlFile)) {
                        $zip->addFile($sqlFile, "database.sql");
                    }

                    $storagePath = config('filesystems.disks.public.root');
                    if (file_exists($storagePath)) {
                        $filesTotal = 0;
                        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($storagePath), \RecursiveIteratorIterator::LEAVES_ONLY);
                        foreach ($files as $name => $file) {
                            if (!$file->isDir()) {
                                $filePath = $file->getRealPath();
                                $relativePath = 'files/' . substr($filePath, strlen($storagePath) + 1);
                                $zip->addFile($filePath, $relativePath);
                                $filesTotal++;
                            }
                        }
                        \Illuminate\Support\Facades\Log::info("Added $filesTotal files to ZIP.");
                    }
                    $zip->close();

                    if ($sqlFile && file_exists($sqlFile))
                        unlink($sqlFile);

                    if (file_exists($zipFile)) {
                        \Illuminate\Support\Facades\Log::info("ZIP created successfully. Sending download.");
                        return response()->download($zipFile)->deleteFileAfterSend(true);
                    } else {
                        \Illuminate\Support\Facades\Log::error("ZIP file missing after close.");
                    }
                } else {
                    \Illuminate\Support\Facades\Log::error("Failed to open ZIP archive.");
                }
            }

            if ($sqlFile && file_exists($sqlFile)) {
                \Illuminate\Support\Facades\Log::info("Sending SQL download.");
                return response()->download($sqlFile)->deleteFileAfterSend(true);
            }

            \Illuminate\Support\Facades\Log::warning("No backup file generated.");
            return back()->with('error', 'ব্যাকআপ ফাইল তৈরি করা সম্ভব হয়নি।');

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Backup download error: " . $e->getMessage());
            return back()->with('error', 'অপ্রত্যাশিত ত্রুটি: ' . $e->getMessage());
        }
    }

    public function importBackup(Request $request)
    {
        // This is a complex logic that usually requires admin confirmation and potentially long execution time.
        // For now, we will add the route and handle the file upload.
        return back()->with('info', 'ইমপোর্ট ফিচারটি বর্তমানে উন্নয়নের পর্যায়ে আছে। সরাসরি SQL ফাইল phpMyAdmin দিয়ে ইমপোর্ট করুন।');
    }
}
