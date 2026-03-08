<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class StudentFieldSeeder extends Seeder
{
    public function run()
    {
        $defaultFields = [
            [
                'label' => 'পিতার নাম (Father Name)',
                'type' => 'text',
                'required' => 1,
                'db_column' => 'father_name',
                'options' => null,
            ],
            [
                'label' => 'মাতার নাম (Mother Name)',
                'type' => 'text',
                'required' => 1,
                'db_column' => 'mother_name',
                'options' => null,
            ],
            [
                'label' => 'অভিভাবকের মোবাইল (Guardian Mobile)',
                'type' => 'text',
                'required' => 1,
                'db_column' => 'phone',
                'options' => null,
            ],
            [
                'label' => 'ঠিকানা (Address)',
                'type' => 'textarea',
                'required' => 1,
                'db_column' => 'address',
                'options' => null,
            ],
            [
                'label' => 'লিঙ্গ (Gender)',
                'type' => 'select',
                'required' => 0,
                'db_column' => 'gender',
                'options' => 'Male, Female',
                'options_list' => ['Male', 'Female'] // Helper for standardized format if needed
            ],
            [
                'label' => 'ধর্ম (Religion)',
                'type' => 'select',
                'required' => 0,
                'db_column' => 'religion',
                'options' => 'Islam, Hindu, Christian, Other',
            ],
            [
                'label' => 'রক্তের গ্রুপ (Blood Group)',
                'type' => 'select',
                'required' => 0,
                'db_column' => 'blood_group',
                'options' => 'A+, A-, B+, B-, O+, O-, AB+, AB-',
            ],
            [
                'label' => 'জন্ম তারিখ (Date of Birth)',
                'type' => 'date',
                'required' => 0,
                'db_column' => 'date_of_birth', // Note: date_of_birth was already there? Yes in migration 2026_02_10_024025
                'options' => null,
            ],
            [
                'label' => 'জরুরি যোগাযোগ (Emergency Contact)',
                'type' => 'text',
                'required' => 0,
                'db_column' => 'emergency_contact',
                'options' => null,
            ],
            // Note: Guardian ID is complex (relation), leaving it out of dynamic builder for now or handling separately?
            // User requested standard fields like these. Guardian dropdown is a specific relation. 
            // I'll leave Guardian ID hardcoded in the view for now as it involves complex logic (Select2 with relation).
            // Or I can add it but type='guardian_select'? No, simpler to keep it static for now as it's a core relation.
        ];

        // Check if setting exists, if so merge or overwrite?
        // Since we are refactoring, we overwrite or ensure these exist.
        // We will fetch existing custom fields if any.

        $setting = Setting::where('key', 'student_custom_fields')->first();
        $existing = $setting ? json_decode($setting->value, true) : [];
        if (!is_array($existing))
            $existing = [];

        // Prepend valid standard fields if not present? 
        // Or just overwrite for this migration step?
        // Let's overwrite to ensure structure is correct with db_column.

        // However, if user added custom fields in previous step, we should keep them.
        // Identify custom fields (those without db_column or with unknown keys).

        $customOnly = array_filter($existing, function ($f) {
            return !isset($f['db_column']);
        });

        $merged = array_merge($defaultFields, $customOnly);

        Setting::updateOrCreate(
            ['key' => 'student_custom_fields'],
            ['value' => json_encode($merged)]
        );
    }
}
