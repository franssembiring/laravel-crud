<?php

namespace App\Http\Controllers;

use App\Models\Role; // <-- 1. Impor Model Role di sini
use Illuminate\Http\Request;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Role';
        // 2. Sekarang bisa panggil Role:: langsung tanpa \App\Models\
        $roles = Role::orderBy('id', 'DESC')->get();
        return view('role.index', compact('title', 'roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Create Role';
        return view('role.create', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Tambahkan validasi sederhana
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Role::create([
            'name' => $request->name,
            // 3. Gunakan boolean() agar 'on' diubah jadi true (1) / false (0)
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->to('role')->with('success', 'Role berhasil dibuat');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $title = "Edit Role";
        $role = \App\Models\Role::findOrFail($id);
        return view('role.edit', compact('role', 'title'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $role = \App\Models\Role::find($id);
        $role->update([
            'name' => $request->name,
            'is_active' => $request->is_active
        ]);
        return redirect()->to('role');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $role = \App\Models\Role::find($id);
        $role->delete();
        return redirect()->to('role');
    }
}
