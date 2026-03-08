<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Setting;
use Illuminate\Support\Facades\View;

class VerifyStudentFormFixes extends Command
{
    protected $signature = 'verify:student-form-fixes';
    protected $description = 'Verify duplicate fields fix and checkbox support';

    public function handle()
    {
        // 1. Setup Custom Fields in Settings
        $customFields = [
            [
                'label' => 'Test Checkbox',
                'type' => 'checkbox',
                'options' => 'I agree',
                'required' => '1',
                'db_column' => ''
            ],
            [
                'label' => 'Test Text',
                'type' => 'text',
                'options' => '',
                'required' => '0',
                'db_column' => ''
            ]
        ];

        // Backup existing settings
        $originalSettings = Setting::where('key', 'student_custom_fields')->value('value');

        Setting::updateOrCreate(
            ['key' => 'student_custom_fields'],
            ['value' => json_encode($customFields)]
        );

        // 2. Render the View
        // We need dummy data for the view
        $classes = \App\Models\AcademicClass::all();
        $categories = \App\Models\StudentCategory::all();
        $guardians = \App\Models\Guardian::all();
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        $customFields = json_decode($settings['student_custom_fields'] ?? '[]', true); // Reload from settings
        $errors = new \Illuminate\Support\MessageBag();

        try {
            $view = View::make('students.create', compact('classes', 'categories', 'guardians', 'customFields', 'errors'))->render();

            // 3. Assertions

            // Check for Checkbox Rendering
            if (strpos($view, 'type="checkbox"') !== false && strpos($view, 'Test Checkbox') !== false) {
                $this->info("SUCCESS: Checkbox field rendered.");
            } else {
                $this->error("FAILURE: Checkbox field NOT rendered.");
            }

            // Check for Duplicates
            // "Test Text" should appear exactly once as a label for the custom field
            // Note: It might appear in value="{{ old(...) }}" references, but we look for the label rendering structure usually.
            // Let's count the occurrences of the Label text within <label> tags if possible, or just raw count.
            // In the Blade loop: <label class="form-label">{{ $field['label'] }} ...</label>
            // So "Test Text" should appear in a label.

            $textLabelCount = substr_count($view, 'Test Text');
            $checkboxLabelCount = substr_count($view, 'Test Checkbox');

            $this->info("frequency of 'Test Text': " . $textLabelCount);

            // We expect it once in the Detailed Information section.
            // If the loop was duplicated, it would be twice.
            // However, we removed the "Other Information" section loop entirely.

            if ($textLabelCount === 1) {
                $this->info("SUCCESS: 'Test Text' appears exactly once (Duplicate fixed).");
            } elseif ($textLabelCount > 1) {
                $this->error("FAILURE: 'Test Text' appears " . $textLabelCount . " times (duplicates may still exist).");
            } else {
                $this->warn("WARNING: 'Test Text' not found (maybe loop logic is broken).");
            }

        } catch (\Exception $e) {
            file_put_contents('error_log.txt', $e->getMessage() . "\n" . $e->getTraceAsString());
            $this->error("Error rendering view: " . $e->getMessage());
        } finally {
            // Restore settings
            if ($originalSettings !== null) {
                Setting::updateOrCreate(['key' => 'student_custom_fields'], ['value' => $originalSettings]);
            } else {
                Setting::where('key', 'student_custom_fields')->delete();
            }
        }
    }
}
