@extends('layouts.layout')

@section('content')

{{-- ================= HEADER ================= --}}
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
    <h1 class="page-title">Data Matakuliah</h1>

    <a href="{{ route('matakuliah.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-folder-plus"></i> Tambah Data
    </a>
</div>

{{-- ================= TABLE ================= --}}
<table>
    <tr>
        <th>No</th>
        <th>Kode Matakuliah</th>
        <th>Nama Matakuliah</th>
        <th style="text-align:center;">Aksi</th>
    </tr>

    @foreach ($matakuliah as $mk)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $mk->kode_matakuliah }}</td>
        <td>{{ $mk->nama_matakuliah }}</td>

        <td style="display:flex; justify-content:center; gap:6px;">
            {{-- EDIT --}}
            <a href="{{ route('matakuliah.edit', $mk->id) }}"
               class="btn btn-warning"
               title="Edit">
                <i class="fa-solid fa-pen-to-square"></i>
            </a>

            {{-- HAPUS --}}
            <button type="button"
                class="btn btn-danger"
                title="Hapus"
                onclick="openDeleteModal('{{ route('matakuliah.destroy', $mk->id) }}')">
                <i class="fa-solid fa-trash"></i>
            </button>
        </td>
    </tr>
    @endforeach
</table>

@endsection

{{-- ================= MODAL DELETE ================= --}}
<div id="deleteModal" class="modal-overlay" style="display:none;">
    <div class="modal-box">
        <h3 style="margin-bottom:10px;">
            <i class="fa-solid fa-triangle-exclamation" style="color:red;"></i>
            Konfirmasi Hapus
        </h3>

        <p>Apakah Anda yakin ingin menghapus data matakuliah ini?</p>

        <form id="deleteForm" method="POST">
            @csrf
            @method('DELETE')

            <div style="margin-top:15px;">
                <button type="submit" class="btn btn-danger">
                    <i class="fa-solid fa-trash"></i> Ya, Hapus
                </button>

                <button type="button"
                        class="btn btn-secondary"
                        onclick="closeDeleteModal()">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ================= CSS MODAL ================= --}}
<style>
.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}

.modal-box {
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    width: 340px;
    text-align: center;
}

.btn-secondary {
    background: #6c757d;
    color: #fff;
    padding: 8px 15px;
    border-radius: 6px;
    margin-left: 8px;
    cursor: pointer;
}
</style>

{{-- ================= JAVASCRIPT ================= --}}
<script>
function openDeleteModal(actionUrl) {
    document.getElementById('deleteForm').action = actionUrl;
    document.getElementById('deleteModal').style.display = 'flex';
}

function closeDeleteModal() {
    document.getElementById('deleteModal').style.display = 'none';
}
</script>
