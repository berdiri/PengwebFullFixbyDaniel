@extends('layout')

@section('content')

<h3 style="margin-bottom:20px;">
    <i class="fa-solid fa-pen-to-square"></i> Edit Jurusan
</h3>

<form action="{{ route('jurusan.update', $jurusan->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label>
            <i class="fa-solid fa-book"></i> Nama Jurusan
        </label>
        <input 
            type="text" 
            name="nama_jurusan" 
            value="{{ $jurusan->nama_jurusan }}" 
            placeholder="Masukkan nama jurusan"
            required
        >
    </div>

    <div class="form-group">
        <label>
            <i class="fa-solid fa-layer-group"></i> Jenjang Pendidikan
        </label>
        <select name="jenjang_pendidikan" required>
            <option value="S1" {{ $jurusan->jenjang_pendidikan == 'S1' ? 'selected' : '' }}>
                S1
            </option>
            <option value="D3" {{ $jurusan->jenjang_pendidikan == 'D3' ? 'selected' : '' }}>
                D3
            </option>
        </select>
    </div>

    <div style="margin-top:20px;">
        <button type="submit" class="btn btn-warning">
            <i class="fa-solid fa-rotate"></i> Update
        </button>

        <a href="{{ route('jurusan.index') }}" class="btn btn-danger">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
    </div>

@endsection
