<?php

namespace App\Repositories;

use App\Contracts\EmployeeProjectRepositoryInterface;
use App\Models\EmployeeProject;

class EmployeeProjectRepository implements EmployeeProjectRepositoryInterface
{
    public function assignEmployeeToProject(array $data)
    {
      
        $existing = EmployeeProject::where('employee_id', $data['employee_id'])
            ->where('project_id', $data['project_id'])
            ->first();

        if ($existing) {
            throw new \Exception('Employee is already assigned to this project');
        }

        return EmployeeProject::create($data);
    }

    public function getAssignedProjects()
    {
        return EmployeeProject::with('employee', 'project')->get();
    }

    public function getEmployeeProjects(int $employeeId)
    {
        return EmployeeProject::with('project')
            ->where('employee_id', $employeeId)
            ->get();
    }

    public function removeAssignment(int $employeeId, int $projectId)
    {
        $assignment = EmployeeProject::where('employee_id', $employeeId)
            ->where('project_id', $projectId)
            ->first();

        if ($assignment) {
            return $assignment->delete();
        }

        return false;
    }
}