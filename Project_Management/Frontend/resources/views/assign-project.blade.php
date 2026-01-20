@extends('layouts.app')

@section('title', 'Assign Project')

@section('content')
<div class="row">
    <div class="col-md-6 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Assign Project to Employee</h5>
            </div>
            <div class="card-body">
                <form id="assignForm">
                    <div class="mb-3">
                        <label for="employee_id" class="form-label">Employee</label>
                        <select class="form-control" id="employee_id" name="employee_id" required>
                            <option value="">Select Employee</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="project_id" class="form-label">Project</label>
                        <select class="form-control" id="project_id" name="project_id" required>
                            <option value="">Select Project</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="assigned_date" class="form-label">Assigned Date</label>
                        <input type="date" class="form-control" id="assigned_date" name="assigned_date" readonly>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-link"></i> Assign Project
                        </button>
                    </div>
                </form>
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
        
 
        if (user.role !== "ADMIN" && user.role !== "MANAGER") {
            window.location.href = "/dashboard";
            return;
        }

 
        if (user.role === "EMPLOYEE") {
            $('a[href="/employees"], a[href="/assign-project"], a[href="/view-assignments"]').parent().hide();
        } else if (user.role === "MANAGER") {
            $('a[href="/my-projects"]').parent().hide();
        }
        
       
        const today = new Date().toISOString().split("T")[0];
        $("#assigned_date").val(today);
        
     
        $.ajax({
            url: "http://localhost:8000/api/employees",
            method: "GET",
            dataType: "json",
            headers: { "Authorization": "Bearer " + token },

            success: function (response) {
                if (response.success) {
                    const select = $("#employee_id");
                    response.data.forEach(employee => {
                        select.append(`<option value="${employee.id}">${employee.name}</option>`);
                    });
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
            headers: { "Authorization": "Bearer " + token },

            success: function (response) {
                if (response.success) {
                    const select = $("#project_id");
                    response.data.forEach(project => {
                        select.append(`<option value="${project.id}">${project.project_name}</option>`);
                    });
                }
            },

            error: function (error) {
                console.log("Error loading projects:", error);
            }
        });


        $("#assignForm").submit(function (e) {
            e.preventDefault();
            
            $.ajax({
                url: "http://localhost:8000/api/assignments/assign",
                method: "POST",
                dataType: "json",
                headers: { "Authorization": "Bearer " + token },
                data: $(this).serialize(),

                success: function (response) {
                    if (response.success) {
                        alert("Project assigned successfully");
                        $("#assignForm")[0].reset();
                        $("#assigned_date").val(today);
                    }
                },

                error: function (error) {
                    alert(error.responseJSON?.message || "Assignment failed");
                }
            });
        });
    });
</script>
@endsection

