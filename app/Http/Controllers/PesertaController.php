<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peserta;

class PesertaController extends Controller
{
    //
    public function index()
    {
        // GET
        // select * from pesertas
        $pesertas = Peserta::get();
        $title = 'Data Peserta Baru';
        return view('peserta.index', compact('pesertas', 'title'));
    }
    public function create()
    {
        $tittle = "Tambah Peserta Baru";
        return view('peserta.create', compact ('tittle'));
    }

// post
    public function store(Request $request)
    {
        $request->validate([
        'name' => 'required|max:50',
        'email' => 'required|email|unique:pesertas,email',
        'age' => 'required',
        'address' => 'nullable'
        ]);
        // INSERT INTO pesertas () VALUES ()
        Peserta::create([
            'name'=> $request->name,
            'email'=> $request->email,
            'age'=> $request->age,
            'address'=> $request->address
        ]);
        return redirect()->to('peserta');
    }
    public function edit(string $id)
    {
        $tittle = 'Edit';
        // SELECT * FROM pesertas WHERE id=$id
        $peserta = Peserta::find($id);
        return view('peserta.edit', compact('peserta', 'tittle'));
    }
    public function update(string $id, Request $request)
    {
        $peserta = Peserta::findOrFail($id);
        $peserta->name = $request->name;
        $peserta->age = $request->age;
        $peserta->email = $request->email;
        $peserta->address = $request->address;
        $peserta->save();

        return redirect()->to('peserta');
    }
        public function delete(string $id)
    {
        $peserta = Peserta::findOrFail($id);
        // DELETE FROM pesertas WHERE id=$id
        $peserta->delete();

        return redirect()->to('peserta');

    }
}
