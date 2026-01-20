@extends('layouts.app')

@section('title', 'My Projects')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">My Assigned Projects</h5>
    </div>
    <div class="card-body">
        <table class="table table-hover" id="myProjectsTable">
            <thead>
                <tr>
                    <th>Project Name</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Assigned Date</th>
                </tr>
            </thead>
            <tbody id="myProjectsTableBody">
              
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function () {
        const token = localStorage.getItem("token");
        const user = JSON.parse(localStorage.getItem("user"));
        
    
        if (!token || !user) {
            window.location.href = "/";
            return;
        }
        
 
        if (user.role !== "EMPLOYEE") {
            window.location.href = "/dashboard";
            return;
        }


        $('a[href="/employees"], a[href="/assign-project"], a[href="/view-assignments"]').parent().hide();
        

        loadMyProjects();

        function loadMyProjects() {

            const employeeId = user.id;
            
            $.ajax({
                url: "http://localhost:8000/api/my-projects",
                method: "GET",
                dataType: "json",
                headers: { "Authorization": "Bearer " + token },

                success: function (response) {
                    if (response.success) {
                        renderMyProjectsTable(response.data);
                    }
                },

                error: function (error) {
                    if (error.status === 403) {
                        alert("You do not have permission to view projects");
                    }
                }
            });
        }

        function renderMyProjectsTable(projects) {
            const tbody = $("#myProjectsTableBody");
            tbody.empty();
            
            if (projects.length === 0) {
                tbody.append(`
                    <tr>
                        <td colspan="4" class="text-center text-muted">
                            No projects assigned to you yet
                        </td>
                    </tr>
                `);
            } else {
                projects.forEach(assignment => {
                    tbody.append(`
                        <tr>
                            <td>${assignment.project?.project_name || 'N/A'}</td>
                            <td>${assignment.project?.start_date || 'N/A'}</td>
                            <td>${assignment.project?.end_date || 'N/A'}</td>
                            <td>${assignment.assigned_date}</td>
                        </tr>
                    `);
                });
            }
        }
    });
</script>
@endsection