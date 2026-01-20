@extends('layouts.app')

@section('title', 'Employees')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Employee Management</h4>

    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-hover" id="employeesTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Created By</th>
                        
                    </tr>
                </thead>
                <tbody id="employeesTableBody">
            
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
            $("#addEmployeeBtn").hide();
            $("#actionsHeader").hide();
        } else if (user.role === "MANAGER") {
            $('a[href="/my-projects"]').parent().hide();
          
            $("#addEmployeeBtn").hide();
            $("#actionsHeader").hide();
        } else if (user.role === "ADMIN") {
        
            $("#addEmployeeBtn").show();
            $("#actionsHeader").show();
        }


        loadEmployees();

        function loadEmployees() {
            $.ajax({
                url: "http://localhost:8000/api/employees",
                method: "GET",
                dataType: "json",
                headers: {
                    "Authorization": "Bearer " + token
                },

                success: function (response) {
                    if (response.success) {
                        renderEmployeesTable(response.data);
                    }
                },

                error: function (error) {
                    if (error.status === 403) {
                        alert("You do not have permission to view employees");
                    } else {
                        alert("Error loading employees");
                    }
                }
            });
        }

        function renderEmployeesTable(employees) {
            const tbody = $("#employeesTableBody");
            tbody.empty();

            const user = JSON.parse(localStorage.getItem("user"));
            const isAdmin = user.role === "ADMIN";

            employees.forEach(employee => {
                let actionsHtml = '';
                if (isAdmin) {
                    // actionsHtml = `
                    //     <td>
                    //         <button class="btn btn-sm btn-warning edit-employee" data-id="${employee.id}">
                    //             <i class="fas fa-edit"></i>
                    //         </button>
                    //         <button class="btn btn-sm btn-danger delete-employee" data-id="${employee.id}">
                    //             <i class="fas fa-trash"></i>
                    //         </button>
                    //     </td>
                    // `;
                } else {
             
                    actionsHtml = '<td></td>';
                }

                tbody.append(`
                    <tr>
                        <td>${employee.id}</td>
                        <td>${employee.name}</td>
                        <td>${employee.email}</td>
                        <td>${employee.creator?.username || 'N/A'}</td>
                        ${actionsHtml}
                    </tr>
                `);
            });
        }


        $("#addEmployeeBtn").click(function () {
            $("#modalTitle").text("Add Employee");
            $("#employeeForm")[0].reset();
            $("#employee_id").val("");
            $("#employeeModal").modal("show");
        });

   
        $(document).on("click", ".edit-employee", function () {
            const id = $(this).data("id");

            $.ajax({
                url: "http://localhost:8000/api/employees/" + id,
                method: "GET",
                dataType: "json",
                headers: {
                    "Authorization": "Bearer " + token
                },

                success: function (response) {
                    if (response.success) {
                        const employee = response.data;
                        $("#modalTitle").text("Edit Employee");
                        $("#employee_id").val(employee.id);
                        $("#name").val(employee.name);
                        $("#email").val(employee.email);
                        $("#employeeModal").modal("show");
                    }
                },

                error: function (error) {
                    alert("Error loading employee details");
                }
            });
        });


        $(document).on("click", ".delete-employee", function () {
            const id = $(this).data("id");

            if (confirm("Are you sure you want to delete this employee?")) {
                $.ajax({
                    url: "http://localhost:8000/api/employees/" + id,
                    method: "DELETE",
                    dataType: "json",
                    headers: {
                        "Authorization": "Bearer " + token
                    },

                    success: function (response) {
                        if (response.success) {
                            alert("Employee deleted successfully");
                            loadEmployees();
                        }
                    },

                    error: function (error) {
                        alert("Error deleting employee");
                    }
                });
            }
        });

     
        $("#employeeForm").submit(function (e) {
            e.preventDefault();

            const id = $("#employee_id").val();
            const method = id ? "PUT" : "POST";
            const url = id ? "http://localhost:8000/api/employees/" + id : "http://localhost:8000/api/employees";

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
                        $("#employeeModal").modal("hide");
                        alert(id ? "Employee updated successfully" : "Employee added successfully");
                        loadEmployees();
                    }
                },

                error: function (error) {
                    alert("Error saving employee");
                }
            });
        });

    });
</script>
@endsection