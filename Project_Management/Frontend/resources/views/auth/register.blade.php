@extends('layouts.guest')

@section('title', 'Register')

@section('content')
<div class="text-center mb-4">
    <h3>Create Account</h3>
    <p class="text-muted">Register for a new account</p>
</div>

<form id="registerForm">
    <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" class="form-control" id="username" name="username" required>
    </div>
    
    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" required minlength="6">
    </div>
    
    <div class="mb-3">
        <label for="role" class="form-label">Role</label>
        <select class="form-control" id="role" name="role" required>
            <option value="">Select Role</option>
            <option value="ADMIN">Admin</option>
            <option value="MANAGER">Manager</option>
            <option value="EMPLOYEE">Employee</option>
        </select>
    </div>
    
    <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary btn-lg">
            <i class="fas fa-user-plus"></i> Register
        </button>
    </div>
    
    <div class="text-center mt-3">
        <a href="/">Already have an account? Login</a>
    </div>
</form>

<div class="alert alert-danger mt-3 d-none" id="errorAlert"></div>
@endsection

@section('scripts')
<script>
    $(document).ready(function () {
        $("#registerForm").submit(function (e) {
            e.preventDefault();

            $.ajax({
                url: "http://localhost:8000/api/register",
                method: "POST",
                dataType: "json",
                data: {
                    username: $("#username").val(),
                    password: $("#password").val(),
                    role: $("#role").val()
                },

                success: function (response) {
                    console.log(response);

                    if (response.success) {
                        alert("Registration Successful!");

                        setTimeout(function () {
                            window.location.href = "/";
                        }, 1000);
                    }
                },

                error: function (error) {
                    if (error.responseJSON.message) {
                        alert(error.responseJSON.message);
                    }
                }
            });
        });
    });
</script>
@endsection