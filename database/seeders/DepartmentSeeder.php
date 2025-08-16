<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Department::create([
            'departement_name' => 'HR Department',
            'max_clock_in_time' => '09:00:00',
            'max_clock_out_time' => '17:00:00',
        ]);

        Department::create([
            'departement_name' => 'IT Department',
            'max_clock_in_time' => '09:30:00',
            'max_clock_out_time' => '17:30:00',
        ]);

        Department::create([
            'departement_name' => 'Finance Department',
            'max_clock_in_time' => '08:45:00',
            'max_clock_out_time' => '16:45:00',
        ]);
    }
}