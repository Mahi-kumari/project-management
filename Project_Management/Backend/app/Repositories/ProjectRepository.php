<?php

namespace App\Repositories;

use App\Contracts\ProjectRepositoryInterface;
use App\Models\Project;

class ProjectRepository implements ProjectRepositoryInterface
{
    public function getAll()
    {
        return Project::with('creator')->get();
    }

    public function findById(int $id)
    {
        return Project::with('creator', 'employees')->find($id);
    }

    public function create(array $data)
    {
        return Project::create($data);
    }

    public function update(int $id, array $data)
    {
        $project = $this->findById($id);
        if ($project) {
            $project->update($data);
        }
        return $project;
    }

    public function delete(int $id)
    {
        $project = $this->findById($id);
        if ($project) {
            return $project->delete();
        }
        return false;
    }

    public function getProjectsWithEmployees()
    {
        return Project::with(['employees' => function($query) {
            $query->orderBy('employee_projects.assigned_date', 'desc');
        }])->get();
    }
}