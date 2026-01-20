<?php

namespace App\Services;

use App\Contracts\EmployeeProjectRepositoryInterface;

class EmployeeProjectService
{
    protected $employeeProjectRepository;

    public function __construct(EmployeeProjectRepositoryInterface $employeeProjectRepository)
    {
        $this->employeeProjectRepository = $employeeProjectRepository;
    }

    public function assignEmployeeToProject(array $data)
    {
        return $this->employeeProjectRepository->assignEmployeeToProject($data);
    }

    public function getAssignedProjects()
    {
        return $this->employeeProjectRepository->getAssignedProjects();
    }

    public function getEmployeeProjects(int $employeeId)
    {
        return $this->employeeProjectRepository->getEmployeeProjects($employeeId);
    }

    public function removeAssignment(int $employeeId, int $projectId)
    {
        return $this->employeeProjectRepository->removeAssignment($employeeId, $projectId);
    }
}