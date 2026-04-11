<x-dashboard-layout>
    <div class="flex flex-col gap-6">
        <div class="flex gap-2 items-center">
            <a href="{{route('guru.index')}}" class="text-2xl">&larr;</a>
            <h1 class="text-2xl">Tambah Guru</h1>
        </div>

        @if ($errors->any())
            <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 w-1/3">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{route('guru.store')}}" class="w-1/3 flex-flex-col" enctype="multipart/form-data">
            @csrf

            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Nama Guru')" />
                <input name="nama" type="text" value="{{ old('nama') }}" class="border-1 border-gray-300 rounded-md" required />
            </div>

            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Email Akun (Untuk Login Guru)')" />
                <input name="email" type="email" value="{{ old('email') }}" class="border-1 border-gray-300 rounded-md" required />
            </div>

            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Password Akun')" />
                <input name="password" type="password" class="border-1 border-gray-300 rounded-md" required />
            </div>

            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Konfirmasi Password Akun')" />
                <input name="password_confirmation" type="password" class="border-1 border-gray-300 rounded-md" required />
            </div>

            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('NIP Guru')" />
                <input name="nip" type="text" value="{{ old('nip') }}" class="border-1 border-gray-300 rounded-md" required />
            </div>
            
            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Mata Pelajaran')" />
                <input name="mata_pelajaran" type="text" value="{{ old('mata_pelajaran') }}" class="border-1 border-gray-300 rounded-md" required />
            </div>
            
            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Jenis Kelamin')" />
                <select name="jenis_kelamin" class="border-1 border-gray-300 rounded-md" required >
                    <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>
            
            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Tempat Lahir')" />
                <input name="tempat_lahir" type="text" value="{{ old('tempat_lahir') }}" class="border-1 border-gray-300 rounded-md" required />
            </div>

            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Tanggal Lahir')" />
                <input name="tanggal_lahir" type="date" value="{{ old('tanggal_lahir') }}" class="border-1 border-gray-300 rounded-md" required />
            </div>

            <div class="flex flex-col gap-2 mt-4">
                <x-input-label :value="__('Foto')" />
                <x-bladewind::filepicker
                    name="foto"
                    required="true"
                    placeholder="Upload Foto"  />
            </div>

            <div class="flex flex-col gap-2">
                <x-bladewind::button can_submit="true" class="py-3 mt-6 text-center rounded-md">
                    Simpan
                </x-bladewind::button>
            </div>
        </form>
    </div>
</x-dashboard-layout>