@extends('layouts.layout')

@section('content')

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Inter', sans-serif;
        background-color: #f5f7fb;
        color: #2c2c2c;
    }

    .page-title {
        font-size: 22px;
        font-weight: 500;
        margin-bottom: 14px;
    }

    .dashboard-container {
        max-width: 820px;
    }

    .dashboard-card {
        background: #ffffff;
        padding: 20px 22px;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
    }

    .dashboard-card h2 {
        font-size: 17px;
        font-weight: 500;
        margin-bottom: 6px;
    }

    .dashboard-card p {
        font-size: 14px;
        line-height: 1.6;
        margin-bottom: 8px;
        color: #444;
    }

    .feature-list {
        margin-top: 10px;
        padding-left: 16px;
    }

    .feature-list li {
        font-size: 13.8px;
        margin-bottom: 4px;
    }

    .note-text {
        margin-top: 10px;
        font-size: 12.8px;
        color: #6b7280;
    }
</style>

<h1 class="page-title">Dashboard</h1>

<div class="dashboard-container">
    <div class="dashboard-card">
        <h2>Selamat Datang, {{ session('user_name') }}</h2>

        <p>
            Dashboard ini digunakan sebagai pusat akses
            Sistem Informasi Akademik.
        </p>

        <ul class="feature-list">
            <li>Login dan Registrasi Pengguna</li>
            <li>Akses Dashboard</li>
            <li>Data Mahasiswa</li>
            <li>Data Jurusan</li>
            <li>Data Matakuliah</li>
        </ul>

        <p class="note-text">
            Informasi pada dashboard akan menyesuaikan
            dengan perubahan data pada sistem.
        </p>
    </div>
</div>

@endsection
