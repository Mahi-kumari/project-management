<?php

namespace App\Http\Controllers;

use App\Services\EmployeeProjectService;
use Illuminate\Http\Request;

class EmployeeProjectController extends Controller
{
    protected $employeeProjectService;

    public function __construct(EmployeeProjectService $employeeProjectService)
    {
        $this->employeeProjectService = $employeeProjectService;
    }

    public function assign(Request $request)
    {
        try {
            $request->validate([
                'employee_id' => 'required|integer|exists:employees,id',
                'project_id' => 'required|integer|exists:projects,id',
            ]);

            $data = $request->all();
            $data['assigned_date'] = now()->format('Y-m-d');

            $assignment = $this->employeeProjectService->assignEmployeeToProject($data);

            return response()->json([
                'success' => true,
                'message' => 'Employee assigned to project successfully',
                'data' => $assignment
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function index()
    {
        try {
            $assignments = $this->employeeProjectService->getAssignedProjects();

            return response()->json([
                'success' => true,
                'data' => $assignments
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function employeeProjects($employeeId)
    {
        try {
            $projects = $this->employeeProjectService->getEmployeeProjects($employeeId);

            return response()->json([
                'success' => true,
                'data' => $projects
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function removeAssignment(Request $request)
    {
        try {
            $request->validate([
                'employee_id' => 'required|integer',
                'project_id' => 'required|integer',
            ]);

            $result = $this->employeeProjectService->removeAssignment(
                $request->employee_id,
                $request->project_id
            );

            if (!$result) {
                return response()->json([
                    'success' => false,
                    'message' => 'Assignment not found'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Assignment removed successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}