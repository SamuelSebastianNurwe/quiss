<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $data = Mahasiswa::all();
        return view('index', compact('data'));
    }

    public function create()
    {
        return view('create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required|unique:mahasiswa',
            'semester' => 'required|numeric',
            'foto' => 'image|nullable'
        ]);

        $fileName = null;
        if ($request->hasFile('foto')) {
            $fileName = time() . '.' . $request->foto->extension();
            $request->foto->move(public_path('foto'), $fileName);
        }

        Mahasiswa::create([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'semester' => $request->semester,
            'foto' => $fileName
        ]);

        return redirect('/mahasiswa')->with('success', 'Data berhasil ditambah!');
    }

    public function destroy($id)
    {
        $mhs = Mahasiswa::findOrFail($id);
        if ($mhs->foto) {
            unlink(public_path('foto/'.$mhs->foto));
        }
        $mhs->delete();
        return back()->with('success', 'Data berhasil dihapus');
    }
}

