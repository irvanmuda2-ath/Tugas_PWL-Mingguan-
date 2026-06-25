<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    public function index()
    {
        $data = Mahasiswa::all();

        return view('mahasiswa.index', compact('data'));
    }

    public function create()
    {
        return view('mahasiswa.create');
    }

    public function store(Request $request)
    {
        Mahasiswa::create([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'jurusan' => $request->jurusan
        ]);

        return redirect('/mahasiswa');
    }

    public function edit($id)
    {
        $data = Mahasiswa::findOrFail($id);

        return view('mahasiswa.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = Mahasiswa::findOrFail($id);

        $data->update([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'jurusan' => $request->jurusan
        ]);

        return redirect('/mahasiswa');
    }

    public function destroy($id)
    {
        Mahasiswa::destroy($id);

        return redirect('/mahasiswa');
    }
}