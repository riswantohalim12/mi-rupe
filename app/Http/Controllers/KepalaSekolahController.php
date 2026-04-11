<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class KepalaSekolahController extends Controller
{
    /**
     * Menampilkan daftar Kepala Sekolah
     */
    public function index()
    {
        // Mengambil data user yang rolenya 'kepala_madrasah'
        $data = User::where('role', 'kepala_madrasah')->get();
        return view('kepala-sekolah.index', compact('data'));
    }

    /**
     * Form tambah Kepala Sekolah baru
     */
    public function create()
    {
        return view('kepala-sekolah.create');
    }

    /**
     * Menyimpan data Kepala Sekolah ke database
     */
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
            'role' => 'kepala_madrasah', // Set role secara otomatis
        ]);

        return redirect()->route('kepala-sekolah.index')->with('success', 'Data Kepala Sekolah berhasil ditambahkan!');
    }

    /**
     * Menghapus data Kepala Sekolah
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('kepala-sekolah.index')->with('success', 'Data berhasil dihapus!');
    }

    /**
     * Menampilkan form edit Kepala Sekolah
     */
    public function edit(string $id)
    {
        $data = User::findOrFail($id);
        return view('kepala-sekolah.edit', compact('data'));
    }

    /**
     * Memperbarui data Kepala Sekolah di database
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            // Pengecualian email agar bisa memakai email yang sama untuk user ini
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        // Jika form password diisi, maka update passwordnya
        // Jika dikosongkan, password lama tetap aman
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('kepala-sekolah.index')->with('success', 'Data Kepala Sekolah berhasil diperbarui!');
    }
}