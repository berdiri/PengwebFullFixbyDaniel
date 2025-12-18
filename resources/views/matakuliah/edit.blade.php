@extends('layouts.layout')

@section('content')

<h1 class="page-title">
    <i></i> Edit Matakuliah
</h1>

<div class="card">
<form action="{{ route('matakuliah.update', $matakuliah->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Kode Matakuliah</label>
    <input type="text"
           name="kode_matakuliah"
           value="{{ $matakuliah->kode_matakuliah }}"
           required>

    <label>Nama Matakuliah</label>
    <input type="text"
           name="nama_matakuliah"
           value="{{ $matakuliah->nama_matakuliah }}"
           required>

    <br><br>

    <button class="btn btn-warning" type="submit">
        <i class="fa-solid fa-rotate"></i> Update
    </button>

    <a href="{{ route('matakuliah.index') }}" class="btn btn-danger">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
</form>
</div>

@endsection
