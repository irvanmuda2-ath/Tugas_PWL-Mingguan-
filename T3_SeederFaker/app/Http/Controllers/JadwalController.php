<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jadwal;

class JadwalController extends Controller
{
    public function index()
    {
        $data = Jadwal::all();

        return view('jadwal.index', compact('data'));
    }

    public function create()
    {
        return view('jadwal.create');
    }

    public function store(Request $request)
    {
        Jadwal::create([
            'dosen_id' => $request->dosen_id,
            'matakuliah_id' => $request->matakuliah_id,
            'hari' => $request->hari,
            'jam' => $request->jam,
            'ruangan' => $request->ruangan
        ]);

        return redirect('/jadwal');
    }

    public function edit($id)
    {
        $data = Jadwal::findOrFail($id);

        return view('jadwal.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = Jadwal::findOrFail($id);

        $data->update([
            'dosen_id' => $request->dosen_id,
            'matakuliah_id' => $request->matakuliah_id,
            'hari' => $request->hari,
            'jam' => $request->jam,
            'ruangan' => $request->ruangan
        ]);

        return redirect('/jadwal');
    }

    public function destroy($id)
    {
        Jadwal::destroy($id);

        return redirect('/jadwal');
    }
}