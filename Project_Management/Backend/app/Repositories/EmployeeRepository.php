<?php

namespace App\Repositories;

use App\Contracts\EmployeeRepositoryInterface;
use App\Models\Employee;

class EmployeeRepository implements EmployeeRepositoryInterface
{
    public function getAll()
    {
        return Employee::with('creator')->get();
    }

    public function findById(int $id)
    {
        return Employee::with('creator', 'projects')->find($id);
    }

    public function create(array $data)
    {
        return Employee::create($data);
    }

    public function update(int $id, array $data)
    {
        $employee = $this->findById($id);
        if ($employee) {
            $employee->update($data);
        }
        return $employee;
    }

    public function delete(int $id)
    {
        $employee = $this->findById($id);
        if ($employee) {
            return $employee->delete();
        }
        return false;
    }

    public function getEmployeesWithProjects()
    {
        return Employee::with(['projects' => function($query) {
            $query->orderBy('employee_projects.assigned_date', 'desc');
        }])->get();
    }
}