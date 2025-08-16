<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Employee;
use App\Models\Department;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hrDepartment = Department::where('departement_name', 'HR Department')->first();
        $itDepartment = Department::where('departement_name', 'IT Department')->first();
        $financeDepartment = Department::where('departement_name', 'Finance Department')->first();

        Employee::create([
            'employee_id' => 'EMP001',
            'departement_id' => $hrDepartment->id,
            'name' => 'John Doe',
            'address' => '123 HR Street',
        ]);

        Employee::create([
            'employee_id' => 'EMP002',
            'departement_id' => $itDepartment->id,
            'name' => 'Jane Smith',
            'address' => '456 IT Avenue',
        ]);

        Employee::create([
            'employee_id' => 'EMP003',
            'departement_id' => $financeDepartment->id,
            'name' => 'Peter Jones',
            'address' => '789 Finance Road',
        ]);

        Employee::create([
            'employee_id' => 'EMP004',
            'departement_id' => $hrDepartment->id,
            'name' => 'Alice Brown',
            'address' => '101 HR Lane',
        ]);
    }
}