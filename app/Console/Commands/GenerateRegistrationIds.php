<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class GenerateRegistrationIds extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'students:generate-registration-ids';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate and assign Registration IDs for all existing students';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting to generate Registration IDs for students...');
        $students = \App\Models\Student::whereNull('registration_id')->get();
        $count = 0;

        foreach ($students as $student) {
            $year = $student->session_year ? substr($student->session_year, 0, 4) : date('Y');
            // Format: YEAR + padded ID (e.g., 20260001)
            $newId = $year . str_pad($student->id, 4, '0', STR_PAD_LEFT);

            // Ensure uniqueness
            while (\App\Models\Student::where('registration_id', $newId)->exists()) {
                $newId++;
            }

            $student->registration_id = $newId;
            $student->save();
            $count++;
        }

        $this->info("Successfully generated Registration IDs for {$count} students.");
    }
}
