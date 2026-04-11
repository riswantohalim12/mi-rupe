<x-dashboard-layout>
    <div class="flex flex-col gap-6 max-w-3xl">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold">Tambah Kepala Madrasah</h1>
            
            <x-bladewind::button tag="a" href="{{ route('kepala-sekolah.index') }}" color="gray" class="py-2 px-4 rounded-md">
                Kembali
            </x-bladewind::button>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <form action="{{ route('kepala-sekolah.store') }}" method="POST" class="flex flex-col gap-5">
                @csrf

                <div class="flex flex-col gap-1">
                    <label for="name" class="font-semibold text-gray-700">Nama Lengkap</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                        class="border-gray-300 rounded-md focus:border-blue-500 focus:ring-blue-500 w-full"
                        placeholder="Masukkan nama lengkap">
                    @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col gap-1">
                    <label for="email" class="font-semibold text-gray-700">Email Login</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                        class="border-gray-300 rounded-md focus:border-blue-500 focus:ring-blue-500 w-full"
                        placeholder="contoh: kepala@madrasah.com">
                    @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col gap-1">
                    <label for="password" class="font-semibold text-gray-700">Password Akun</label>
                    <input type="password" name="password" id="password" required
                        class="border-gray-300 rounded-md focus:border-blue-500 focus:ring-blue-500 w-full"
                        placeholder="Masukkan password untuk login">
                    <small class="text-gray-500">Minimal 8 karakter.</small>
                    @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mt-4">
                    <x-bladewind::button can_submit="true" class="w-full py-3 rounded-md">
                        Simpan Data
                    </x-bladewind::button>
                </div>
            </form>
        </div>
    </div>
</x-dashboard-layout>