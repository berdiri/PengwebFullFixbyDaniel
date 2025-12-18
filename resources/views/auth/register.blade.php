@extends('layouts.auth-layout')

@section('content')

<h2>SIGNUP</h2>

<form action="/register" method="POST">
    @csrf

    <label>Nama Lengkap</label>
    <input type="text" name="name" required>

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
        <i class="bi bi-person-plus"></i>
        Register
    </button>

    <div class="link">
        Already have an account? <a href="/login">Login</a>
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
