@extends('layouts.app')

@section('title', 'Projects')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Project Management</h4>
     
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-hover" id="projectsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Project Name</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Created By</th>
                    </tr>
                </thead>
                <tbody id="projectsTableBody">
                 
                </tbody>
            </table>
        </div>
    </div>


    <div class="modal fade" id="projectModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Add Project</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="projectForm">
                    <div class="modal-body">
                        <input type="hidden" id="project_id" name="id">
                        <div class="mb-3">
                            <label for="project_name" class="form-label">Project Name</label>
                            <input type="text" class="form-control" id="project_name" name="project_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="start_date" class="form-label">Start Date</label>
                            <input type="date" class="form-control" id="start_date" name="start_date" required>
                        </div>
                        <div class="mb-3">
                            <label for="end_date" class="form-label">End Date</label>
                            <input type="date" class="form-control" id="end_date" name="end_date" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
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
            $("#addProjectBtn").hide();
            $("#actionsHeader").hide();
        } else if (user.role === "MANAGER") {
            $('a[href="/my-projects"]').parent().hide();
        e
            $("#addProjectBtn").hide();
            $("#actionsHeader").hide();
        } else if (user.role === "ADMIN") {
            
            $("#addProjectBtn").show();
            $("#actionsHeader").show();
        }


        loadProjects();

        function loadProjects() {
            $.ajax({
                url: "http://localhost:8000/api/projects",
                method: "GET",
                dataType: "json",
                headers: {
                    "Authorization": "Bearer " + token
                },

                success: function (response) {
                    if (response.success) {
                        renderProjectsTable(response.data);
                    }
                },

                error: function (error) {
                    if (error.status === 403) {
                        alert("You do not have permission to view projects");
                    }
                }
            });
        }

        function renderProjectsTable(projects) {
            const tbody = $("#projectsTableBody");
            tbody.empty();

            const user = JSON.parse(localStorage.getItem("user"));
            const isAdmin = user.role === "ADMIN";

            projects.forEach(project => {
                let actionsHtml = '';
                if (isAdmin) {
                    // actionsHtml = `
                    //     <td>
                    //         <button class="btn btn-sm btn-warning edit-project" data-id="${project.id}">
                    //             <i class="fas fa-edit"></i>
                    //         </button>
                    //         <button class="btn btn-sm btn-danger delete-project" data-id="${project.id}">
                    //             <i class="fas fa-trash"></i>
                    //         </button>
                    //     </td>
                    // `;
                } else {
             
                    actionsHtml = '<td></td>';
                }

                tbody.append(`
                    <tr>
                        <td>${project.id}</td>
                        <td>${project.project_name}</td>
                        <td>${project.start_date}</td>
                        <td>${project.end_date}</td>
                        <td>${project.creator?.username || 'N/A'}</td>
                        ${actionsHtml}
                    </tr>
                `);
            });
        }

      
        $("#addProjectBtn").click(function () {
            $("#modalTitle").text("Add Project");
            $("#projectForm")[0].reset();
            $("#project_id").val("");
            const today = new Date().toISOString().split("T")[0];
            $("#start_date").val(today);
            $("#projectModal").modal("show");
        });

 
        $(document).on("click", ".edit-project", function () {
            const id = $(this).data("id");

            $.ajax({
                url: "http://localhost:8000/api/projects/" + id,
                method: "GET",
                dataType: "json",
                headers: {
                    "Authorization": "Bearer " + token
                },

                success: function (response) {
                    if (response.success) {
                        const project = response.data;
                        $("#modalTitle").text("Edit Project");
                        $("#project_id").val(project.id);
                        $("#project_name").val(project.project_name);
                        $("#start_date").val(project.start_date);
                        $("#end_date").val(project.end_date);
                        $("#projectModal").modal("show");
                    }
                },

                error: function (error) {
                    alert("Error loading project details");
                }
            });
        });

    
        $(document).on("click", ".delete-project", function () {
            const id = $(this).data("id");

            if (confirm("Are you sure you want to delete this project?")) {
                $.ajax({
                    url: "http://localhost:8000/api/projects/" + id,
                    method: "DELETE",
                    dataType: "json",
                    headers: {
                        "Authorization": "Bearer " + token
                    },

                    success: function (response) {
                        if (response.success) {
                            alert("Project deleted successfully");
                            loadProjects();
                        }
                    },

                    error: function (error) {
                        alert("Error deleting project");
                    }
                });
            }
        });

   
        $("#projectForm").submit(function (e) {
            e.preventDefault();

            const id = $("#project_id").val();
            const method = id ? "PUT" : "POST";
            const url = id ? "http://localhost:8000/api/projects/" + id : "http://localhost:8000/api/projects";

            $.ajax({
                url: url,
                method: method,
                dataType: "json",
                headers: {
                    "Authorization": "Bearer " + token
                },
                data: $(this).serialize(),

                success: function (response) {
                    if (response.success) {
                        $("#projectModal").modal("hide");
                        alert(id ? "Project updated successfully" : "Project added successfully");
                        loadProjects();
                    }
                },

                error: function (error) {
                    alert("Error saving project");
                }
            });
        });

    });
</script>
@endsection