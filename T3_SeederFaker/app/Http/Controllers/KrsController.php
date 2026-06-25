<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Krs;

class KrsController extends Controller
{
    public function index()
    {
        $data = Krs::all();

        return view('krs.index', compact('data'));
    }

    public function create()
    {
        return view('krs.create');
    }

    public function store(Request $request)
    {
        Krs::create([
            'mahasiswa_id' => $request->mahasiswa_id,
            'jadwal_id' => $request->jadwal_id
        ]);

        return redirect('/krs');
    }

    public function edit($id)
    {
        $data = Krs::findOrFail($id);

        return view('krs.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = Krs::findOrFail($id);

        $data->update([
            'mahasiswa_id' => $request->mahasiswa_id,
            'jadwal_id' => $request->jadwal_id
        ]);

        return redirect('/krs');
    }

    public function destroy($id)
    {
        Krs::destroy($id);

        return redirect('/krs');
    }
}