<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use RealRashid\SweetAlert\Facades\Alert;

class OrangTuaController extends Controller
{
    public function index()
    {
        $data = User::where('role', 'orangtua')->get();
        return view('orang-tua.index', compact('data'));
    }

    public function create()
    {
        return view('orang-tua.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'orangtua', // Set role otomatis
        ]);

        Alert::success('Berhasil', 'Data Orang Tua berhasil ditambahkan!');
        return redirect()->route('orang-tua.index');
    }

    public function show(string $id) {}

    public function edit(string $id)
    {
        $data = User::findOrFail($id);
        return view('orang-tua.edit', compact('data'));
    }

    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        Alert::success('Berhasil', 'Data Orang Tua berhasil diperbarui!');
        return redirect()->route('orang-tua.index');
    }

    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        Alert::success('Berhasil', 'Data Orang Tua berhasil dihapus!');
        return redirect()->route('orang-tua.index');
    }
}