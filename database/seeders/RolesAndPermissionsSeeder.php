<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // create permissions
        // We can group them by feature
        $permissions = [
            'student-list',
            'student-create',
            'student-edit',
            'student-delete',
            'fee-collect',
            'fee-reports',
            'fee-setup',
            'attendance-take',
            'attendance-report',
            'exam-setup',
            'marks-entry',
            'result-view',
            'staff-management',
            'leave-management',
            'payroll-manage',
            'salary-disburse',
            'role-permission-management',
            'hostel-management',
            'hostel-room-manage',
            'meal-manage',
            'hostel-attendance',
            'inventory-manage',
            'stock-report',
            'item-category-manage',
            'book-list',
            'book-issue',
            'book-return',
            'library-report',
            'transport-manage',
            'notice-manage',
            'visitor-log',
            'admission-inquiry',
            'income-entry',
            'expense-entry',
            'admit-card-generate',
            'result-publish',
            'tabulation-sheet',
            'allow-discount',

            // Daily Activities (দৈনিক কার্যক্রম)
            'daily-activity-view',
            'daily-activity-create',
            'daily-activity-delete',

            // Scholarship Applications (বৃত্তি আবেদন)
            'scholarship-application-view',
            'scholarship-application-action', // Approve/Reject

            // General Applications (সাধারণ আবেদন - ছুটি/TC)
            'application-view',
            'application-action', // Approve/Reject

            // New Granular Permissions
            'academic-setup',
            'donation-manage',
            'hifz-manage',
            'routine-manage',
            'syllabus-manage',
            'seat-plan-manage',
            'password-reset-manage',
            'payment-method-manage',
            'homework-manage',
            'online-admission-manage',
            'gallery-manage',
            'discipline-manage',
            'report-card-generate',
            'audit-log-view',
            'data-export',
            'certificate-manage',
            'scholarship-fund-manage',
            'cash-disbursement-manage',
            'bulk-sms-manage',
            'calendar-manage',
            'guardian-manage',
            'message-manage',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // create roles and assign existing permissions
        $teacherRole = Role::firstOrCreate(['name' => 'Teacher']);
        $teacherRole->syncPermissions([
            'student-list',
            'attendance-take',
            'attendance-report',
            'marks-entry',
            'result-view'
        ]);

        $accountantRole = Role::firstOrCreate(['name' => 'Accountant']);
        $accountantRole->syncPermissions([
            'student-list',
            'student-create',
            'fee-collect',
            'fee-reports'
        ]);

        // The Admin role gets all permissions.
        // A Super-Admin role created by Spatie will automatically get all permissions.
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $adminRole->syncPermissions(Permission::all());

        // Create a demo admin user
        $adminUser = User::where('email', 'admin@example.com')->first();
        if (!$adminUser) {
            $adminUser = User::factory()->create([
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => bcrypt('password'), // Change this password
                'role' => 'admin', // Keep our old role column for simple checks
            ]);
        }
        $adminUser->assignRole($adminRole);

        // You can create demo teacher/accountant users similarly
    }
}