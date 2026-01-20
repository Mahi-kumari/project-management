@extends('layouts.app')

@section('title', 'View Assignments')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Project Assignments</h5>
    </div>
    <div class="card-body">
        <table class="table table-hover" id="assignmentsTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Employee</th>
                    <th>Project</th>
                    <th>Assigned Date</th>
             
                </tr>
            </thead>
            <tbody id="assignmentsTableBody">
       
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
  
        if (user.role !== "ADMIN" && user.role !== "MANAGER") {
            window.location.href = "/dashboard";
            return;
        }


        if (user.role === "EMPLOYEE") {
            $('a[href="/employees"], a[href="/assign-project"], a[href="/view-assignments"]').parent().hide();
        } else if (user.role === "MANAGER") {
            $('a[href="/my-projects"]').parent().hide();
        }
        
        loadAssignments();

        function loadAssignments() {
            $.ajax({
                url: "http://localhost:8000/api/assignments",
                method: "GET",
                dataType: "json",
                headers: { "Authorization": "Bearer " + token },

                success: function (response) {
                    if (response.success) {
                        renderAssignmentsTable(response.data);
                    }
                },

                error: function (error) {
                    if (error.status === 403) {
                        alert("You do not have permission to view assignments");
                    }
                }
            });
        }

        function renderAssignmentsTable(assignments) {
            const tbody = $("#assignmentsTableBody");
            tbody.empty();
            
            assignments.forEach(assignment => {
                tbody.append(`
                    <tr>
                        <td>${assignment.id}</td>
                        <td>${assignment.employee?.name || 'N/A'}</td>
                        <td>${assignment.project?.project_name || 'N/A'}</td>
                        <td>${assignment.assigned_date}</td>
                       
                    </tr>
                `);
            });
        }

    });
</script>
@endsection