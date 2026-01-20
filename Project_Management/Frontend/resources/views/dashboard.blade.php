@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Total Employees</h6>
                        <h2 class="mb-0" id="total-employees">0</h2>
                    </div>
                    <div class="icon">
                        <i class="fas fa-users fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Total Projects</h6>
                        <h2 class="mb-0" id="total-projects">0</h2>
                    </div>
                    <div class="icon">
                        <i class="fas fa-project-diagram fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-subtitle mb-2">Assignments</h6>
                        <h2 class="mb-0" id="total-assignments">0</h2>
                    </div>
                    <div class="icon">
                        <i class="fas fa-link fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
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

        
        if (user.role === "EMPLOYEE") {
            $('a[href="/employees"], a[href="/assign-project"], a[href="/view-assignments"]').parent().hide();
        } else if (user.role === "MANAGER") {
            $('a[href="/my-projects"]').parent().hide();
        }


        $.ajax({
            url: "http://localhost:8000/api/employees",
            method: "GET",
            dataType: "json",
            headers: {
                "Authorization": "Bearer " + token
            },

            success: function (response) {
                if (response.success) {
                    $("#total-employees").text(response.data.length);
                }
            },

            error: function (error) {
                console.log("Error loading employees:", error);
            }
        });


        $.ajax({
            url: "http://localhost:8000/api/projects",
            method: "GET",
            dataType: "json",
            headers: {
                "Authorization": "Bearer " + token
            },

            success: function (response) {
                if (response.success) {
                    $("#total-projects").text(response.data.length);
                }
            },

            error: function (error) {
                console.log("Error loading projects:", error);
            }
        });

   
        $.ajax({
            url: "http://localhost:8000/api/assignments",
            method: "GET",
            dataType: "json",
            headers: {
                "Authorization": "Bearer " + token
            },

            success: function (response) {
                if (response.success) {
                    $("#total-assignments").text(response.data.length);
                    
      
                    const recent = response.data.slice(0, 5);
                    let html = "";
                    
                    if (recent.length > 0) {
                        html = '<div class="list-group">';
                        recent.forEach(assignment => {
                            html += `
                            <div class="list-group-item">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">${assignment.employee?.name || 'N/A'} assigned to ${assignment.project?.project_name || 'N/A'}</h6>
                                    <small>${assignment.assigned_date}</small>
                                </div>
                            </div>`;
                        });
                        html += '</div>';
                    } else {
                        html = '<p class="text-center text-muted">No recent activities</p>';
                    }
                    
                    $("#recent-activities").html(html);
                }
            },

            error: function (error) {
                console.log("Error loading assignments:", error);
            }
        });

    });
</script>
@endsection