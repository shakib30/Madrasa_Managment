<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudentCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run() {
        $cats = ['Non-Residential', 'Residential', 'Lillah'];
        foreach($cats as $c) \App\Models\StudentCategory::create(['name'=>$c]);
    }


    
}

