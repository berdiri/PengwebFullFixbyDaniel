@extends('layouts.auth-layout')

@section('content')

<h2>LOGIN</h2>

<form action="/login" method="POST">
    @csrf

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Password</label>
    <div style="position: relative;">
        <input type="password" name="password" id="password" required>

        <i class="bi bi-eye-slash"
           id="togglePassword"
           style="
                position: absolute;
                top: 50%;
                right: 10px;
                transform: translateY(-50%);
                cursor: pointer;
            ">
        </i>
    </div>

    <button type="submit" class="btn">
        <i class="bi bi-box-arrow-in-right"></i>
        Log In
    </button>

    <div class="link">
        Don’t have an account? <a href="/register">Signup</a>
    </div>
</form>

<script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    togglePassword.addEventListener('click', function () {
        const type = passwordInput.getAttribute('type') === 'password'
            ? 'text'
            : 'password';

        passwordInput.setAttribute('type', type);

        this.classList.toggle('bi-eye');
        this.classList.toggle('bi-eye-slash');
    });
</script>

@endsection
