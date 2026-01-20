<?php

namespace App\Contracts;

interface EmployeeProjectRepositoryInterface
{
    public function assignEmployeeToProject(array $data);
    public function getAssignedProjects();
    public function getEmployeeProjects(int $employeeId);
    public function removeAssignment(int $employeeId, int $projectId);
}