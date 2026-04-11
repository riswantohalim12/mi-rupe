<x-dashboard-layout>
    <div class="flex flex-col gap-6 max-w-3xl">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold">Tambah Akun Orang Tua</h1>
            <x-bladewind::button tag="a" href="{{ route('orang-tua.index') }}" color="gray" class="py-2 px-4 rounded-md">Kembali</x-bladewind::button>
        </div>

        @if ($errors->any())
            <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <form action="{{ route('orang-tua.store') }}" method="POST" class="flex flex-col gap-5">
                @csrf
                <div class="flex flex-col gap-1">
                    <label class="font-semibold text-gray-700">Nama Orang Tua / Wali</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="border-gray-300 rounded-md">
                </div>
                <div class="flex flex-col gap-1">
                    <label class="font-semibold text-gray-700">Email Akun (Untuk Login)</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="border-gray-300 rounded-md">
                </div>
                <div class="flex flex-col gap-1">
                    <label class="font-semibold text-gray-700">Password Akun</label>
                    <input type="password" name="password" required class="border-gray-300 rounded-md">
                    <small class="text-gray-500">Minimal 8 karakter.</small>
                </div>
                <div class="mt-4">
                    <x-bladewind::button can_submit="true" class="w-full py-3 rounded-md">Simpan Data</x-bladewind::button>
                </div>
            </form>
        </div>
    </div>
</x-dashboard-layout>