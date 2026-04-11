<x-dashboard-layout>
    <div class="flex flex-col gap-6 max-w-3xl">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold">Edit Akun Orang Tua</h1>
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
            <form action="{{ route('orang-tua.update', $data->id) }}" method="POST" class="flex flex-col gap-5">
                @csrf
                @method('PUT')
                <div class="flex flex-col gap-1">
                    <label class="font-semibold text-gray-700">Nama Orang Tua / Wali</label>
                    <input type="text" name="name" value="{{ old('name', $data->name) }}" required class="border-gray-300 rounded-md">
                </div>
                <div class="flex flex-col gap-1">
                    <label class="font-semibold text-gray-700">Email Akun</label>
                    <input type="email" name="email" value="{{ old('email', $data->email) }}" required class="border-gray-300 rounded-md">
                </div>
                <div class="flex flex-col gap-1">
                    <label class="font-semibold text-gray-700">Password Baru <span class="text-gray-400 font-normal">(Opsional)</span></label>
                    <input type="password" name="password" class="border-gray-300 rounded-md">
                    <small class="text-gray-500">Kosongkan jika tidak ingin mengubah password.</small>
                </div>
                <div class="mt-4">
                    <x-bladewind::button can_submit="true" class="w-full py-3 rounded-md">Simpan Perubahan</x-bladewind::button>
                </div>
            </form>
        </div>
    </div>
</x-dashboard-layout>