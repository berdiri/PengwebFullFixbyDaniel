<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Jurusan;

class MahasiswaController extends Controller
{
    public function index()
    {
        $data = Mahasiswa::with('jurusan')->get();
        return view('mahasiswa.index', compact('data'));
    }

    public function create()
    {
        $jurusan = Jurusan::all();  // <--- WAJIB ADA
        return view('mahasiswa.create', compact('jurusan'));
    }

    public function store(Request $request)
    {
        $mhs = new Mahasiswa();
        $mhs->nama = $request->nama;
        $mhs->nim = $request->nim;
        $mhs->jurusan_id = $request->jurusan_id;

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFoto = time()."_".$file->getClientOriginalName();
            $file->move(public_path('uploads/mahasiswa'), $namaFoto);
            $mhs->foto = $namaFoto;
        }

        $mhs->save();

        return redirect()->route('mahasiswa.index');
    }

    public function edit($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $jurusan = Jurusan::all(); // <--- WAJIB

        return view('mahasiswa.edit', compact('mahasiswa', 'jurusan'));
    }

    public function update(Request $request, $id)
    {
        $mhs = Mahasiswa::findOrFail($id);
        $mhs->nama = $request->nama;
        $mhs->nim = $request->nim;
        $mhs->jurusan_id = $request->jurusan_id;

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFoto = time()."_".$file->getClientOriginalName();
            $file->move(public_path('uploads/mahasiswa'), $namaFoto);
            $mhs->foto = $namaFoto;
        }

        $mhs->save();

        return redirect()->route('mahasiswa.index');
    }

    public function destroy($id)
    {
        Mahasiswa::destroy($id);
        return redirect()->route('mahasiswa.index');
    }
}
