<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dosen;

class DosenController extends Controller
{
    public function index()
    {
        $data = Dosen::all();

        return view('dosen.index', compact('data'));
    }

    public function create()
    {
        return view('dosen.create');
    }

    public function store(Request $request)
    {
        Dosen::create([
            'nidn' => $request->nidn,
            'nama' => $request->nama
        ]);

        return redirect('/dosen');
    }

    public function edit($id)
    {
        $data = Dosen::findOrFail($id);

        return view('dosen.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = Dosen::findOrFail($id);

        $data->update([
            'nidn' => $request->nidn,
            'nama' => $request->nama
        ]);

        return redirect('/dosen');
    }

    public function destroy($id)
    {
        Dosen::destroy($id);

        return redirect('/dosen');
    }
}