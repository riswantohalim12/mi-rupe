<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class GuruController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Guru::all();
        return view('guru.index', ['data' => $data]);
    }

    public function all()
    {
        $data = Guru::orderBy('id', 'DESC')->get();
        return view('guru.all', ['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('guru.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            // 1. Validasi Input
            $request->validate([
                'nama' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email', 
                'password' => 'required|confirmed|min:8',
            ]);

            // 2. Buat Akun User DULU
            $user = User::create([
                'name' => $request->nama,
                'email' => $request->email,
                'password' => Hash::make($request->password), 
                'role' => 'guru' 
            ]);
            
            // 3. Proses Foto (PERBAIKAN DI SINI)
            // Berikan nilai default 'default.jpg' alih-alih null
            $filename = 'default.jpg'; 
            
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $filename = date('YmdHi') . $file->getClientOriginalName();
                $file->move(public_path('/images/guru/'), $filename);
            }
            
            // 4. Buat Profil Guru
            Guru::create([
                'id_user' => $user->id,
                'nama' => $request->nama,
                'nip' => $request->nip,
                'foto' => $filename, // Sekarang ini akan berisi 'default.jpg' jika gagal upload
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'mata_pelajaran' => $request->mata_pelajaran,
                'jenis_kelamin' => $request->jenis_kelamin
            ]);

            DB::commit();
            Alert::success('Berhasil', 'Berhasil Menambah Guru dan Akun Login');
            return redirect()->route('guru.index');

        } catch(\Exception $e) {
            DB::rollBack();
            Alert::error('Gagal', 'Terjadi kesalahan: '. $e->getMessage());
            return redirect()->route('guru.create')->withInput(); 
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Guru $guru)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Guru $guru)
    {
        return view('guru.edit', ['guru' => $guru]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Guru $guru)
    {
        // Validasi singkat
        $request->validate([
            'nama' => 'required|string|max:255',
            // tambahkan yang lain jika perlu
        ]);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('/images/guru/'), $filename);
            $guru->foto = $filename;
        }
        
        $guru->nama = $request->nama;
        $guru->nip = $request->nip;
        $guru->tanggal_lahir = $request->tanggal_lahir;
        $guru->tempat_lahir = $request->tempat_lahir;
        $guru->mata_pelajaran = $request->mata_pelajaran;
        $guru->jenis_kelamin = $request->jenis_kelamin;
        $guru->save();

        // Optional: Update nama di tabel Users jika nama guru diubah
        if($guru->id_user) {
            $user = User::find($guru->id_user);
            if($user){
                $user->name = $request->nama;
                $user->save();
            }
        }

        Alert::success('Berhasil', 'Berhasil Mengubah Data Guru!');
        return redirect()->route('guru.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Guru $guru)
    {
        // Cari user yang terkait dulu
        $user = User::find($guru->id_user);
        
        // Hapus guru
        $guru->delete();
        
        // Hapus user
        if($user) {
            $user->delete();
        }

        Alert::success('Berhasil', 'Berhasil Menghapus Guru dan Akun Login');
        return redirect()->route('guru.index');
    }
}