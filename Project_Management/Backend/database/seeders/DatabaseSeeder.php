<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Employee;
use App\Models\Project;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
 
        $admin = User::create([
            'username' => 'admin',
            'password_hash' => Hash::make('admin123'),
            'role' => 'ADMIN',
            'is_active' => true
        ]);

        $manager = User::create([
            'username' => 'manager',
            'password_hash' => Hash::make('manager123'),
            'role' => 'MANAGER',
            'is_active' => true
        ]);

        $employee = User::create([
            'username' => 'employee',
            'password_hash' => Hash::make('employee123'),
            'role' => 'EMPLOYEE',
            'is_active' => true
        ]);


        $employees = [
            ['name' => 'Shikha', 'email' => 'shikha@company.com', 'created_by' => $admin->id],
            ['name' => 'Manisha', 'email' => 'manisha@company.com', 'created_by' => $admin->id],
            ['name' => 'Shruti', 'email' => 'shruti@company.com', 'created_by' => $admin->id],
            ['name' => 'Alisha', 'email' => 'alisha@company.com', 'created_by' => $admin->id],
            ['name' => 'Niraj', 'email' => 'niraj@company.com', 'created_by' => $admin->id],
        ];

        foreach ($employees as $employeeData) {
            Employee::create($employeeData);
        }

       
        $projects = [
            ['project_name' => 'Website Design', 'start_date' => '2025-01-01', 'end_date' => '2025-06-30', 'created_by' => $admin->id],
            ['project_name' => 'Mobile App Development', 'start_date' => '2025-02-01', 'end_date' => '2025-08-31', 'created_by' => $admin->id],
            ['project_name' => 'Database Project', 'start_date' => '2025-03-01', 'end_date' => '2025-05-31', 'created_by' => $admin->id],
            ['project_name' => 'Security Project', 'start_date' => '2025-04-01', 'end_date' => '2025-07-31', 'created_by' => $admin->id],
            ['project_name' => 'CRM Project', 'start_date' => '2025-05-01', 'end_date' => '2025-12-31', 'created_by' => $admin->id],
        ];

        foreach ($projects as $projectData) {
            Project::create($projectData);
        }

       
        $employee1 = Employee::find(1);
        $project1 = Project::find(1);
        $project2 = Project::find(2);
        
  
        $employee1->projects()->attach($project1->id, ['assigned_date' => now()]);
        $employee1->projects()->attach($project2->id, ['assigned_date' => now()]);
        
      
        Employee::find(2)->projects()->attach(Project::find(3)->id, ['assigned_date' => now()]);
        Employee::find(3)->projects()->attach(Project::find(4)->id, ['assigned_date' => now()]);
    }
}