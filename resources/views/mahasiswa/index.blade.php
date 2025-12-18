@extends('layouts.layout')

@section('content')

{{-- HEADER --}}
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
    <h1 class="page-title">Data Mahasiswa</h1>

    <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-folder-plus"></i> Tambah Data
    </a>
</div>

{{-- TABLE --}}
<table>
    <tr>
        <th>Foto</th>
        <th>NIM</th>
        <th>Nama</th>
        <th>Jurusan</th>
        <th>Aksi</th>
    </tr>

    @foreach($data as $m)
    <tr>
        <td>
            @if($m->foto)
                <img src="{{ asset('uploads/mahasiswa/'.$m->foto) }}"
                     width="60" style="border-radius:6px;">
            @else
                -
            @endif
        </td>

        <td>{{ $m->nim }}</td>
        <td>{{ $m->nama }}</td>
        <td>{{ $m->jurusan->nama_jurusan }}</td>

        <td style="display:flex; gap:6px;">
            {{-- EDIT --}}
            <a href="{{ route('mahasiswa.edit', $m->id) }}"
               class="btn btn-warning" title="Edit">
                <i class="fa-solid fa-pen-to-square"></i>
            </a>

            {{-- HAPUS --}}
            <button type="button"
                class="btn btn-danger"
                title="Hapus"
                onclick="openDeleteModal('{{ route('mahasiswa.destroy', $m->id) }}')">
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

        <p>Apakah Anda yakin ingin menghapus data ini?</p>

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
    const modal = document.getElementById('deleteModal');
    const form  = document.getElementById('deleteForm');

    form.action = actionUrl;
    modal.style.display = 'flex';
}

function closeDeleteModal() {
    document.getElementById('deleteModal').style.display = 'none';
}
</script>
