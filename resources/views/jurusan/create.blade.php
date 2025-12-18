@extends('layouts.layout')

@section('title', 'Data Jurusan')

@section('content')
    <h1 class="page-title">Data Jurusan</h1>
    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Jurusan</th>
                    <th>Jenjang Pendidikan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($jurusan as $i => $j)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $j->nama_jurusan }}</td>
                        <td>{{ $j->jenjang_pendidikan }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection