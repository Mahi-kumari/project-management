@extends('layouts.guest')

@section('title', 'Login')

@section('content')
<div class="text-center mb-4">
    <h3>Project Management System</h3>
    <p class="text-muted">Sign in to your account</p>
</div>

<form id="loginForm">
    <div class="mb-3">
        <label for="username" class="form-label">Username</label>
        <input type="text" class="form-control" id="username" name="username" required>
    </div>
    
    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" required>
    </div>
    
    <div class="d-grid gap-2">
        <button type="submit" class="btn btn-primary btn-lg">
            <i class="fas fa-sign-in-alt"></i> Sign In
        </button>
    </div>
    
    <div class="text-center mt-3">
        <a href="/register">Don't have an account? Register</a>
    </div>
</form>

<div class="alert alert-danger mt-3 d-none" id="errorAlert"></div>
@endsection

@section('scripts')
<script>
    $(document).ready(function () {
        $("#loginForm").submit(function (e) {
            e.preventDefault();

            $.ajax({
                url: "http://localhost:8000/api/login",
                method: "POST",
                dataType: "json",
                data: {
                    username: $("#username").val(),
                    password: $("#password").val()
                },

                success: function (response) {
                    console.log(response);

                    if (response.token) {
                        localStorage.setItem("token", response.token);
                        localStorage.setItem("user", JSON.stringify(response.user));

                        alert("Login Successful");

                        setTimeout(function () {
                            window.location.href = "/dashboard";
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