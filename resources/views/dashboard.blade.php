<x-dashboard-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }} - {{ ucwords(str_replace('_', ' ', Auth::user()->role)) }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- ========================================== --}}
            {{-- TAMPILAN UNTUK ADMIN                       --}}
            {{-- ========================================== --}}
            @if(Auth::user()->role == 'admin')
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-blue-500 p-6 rounded-lg shadow text-white">
                    <h3 class="text-lg font-bold">Total Siswa</h3>
                    <p class="text-3xl">{{ \App\Models\Siswa::count() }}</p>
                </div>
                <div class="bg-green-500 p-6 rounded-lg shadow text-white">
                    <h3 class="text-lg font-bold">Total Guru</h3>
                    <p class="text-3xl">{{ \App\Models\Guru::count() }}</p>
                </div>
                <div class="bg-yellow-500 p-6 rounded-lg shadow text-white">
                    <h3 class="text-lg font-bold">Pengumuman</h3>
                    <p class="text-3xl">{{ \App\Models\Pengumuman::count() }}</p>
                </div>
            </div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-bold text-lg mb-4">Panel Kontrol Admin</h3>
                <p>Selamat datang Admin, Anda memiliki akses penuh ke manajemen Data Master (Agenda, Guru, Galeri, Siswa, Kelas, dan Mapel).</p>
                <div class="mt-4 grid grid-cols-1 md:grid-cols-4 gap-4">
                    <a href="{{ route('siswa.index') }}" class="block p-4 bg-gray-100 hover:bg-blue-100 rounded text-center font-semibold">Kelola Siswa</a>
                    <a href="{{ route('guru.index') }}" class="block p-4 bg-gray-100 hover:bg-green-100 rounded text-center font-semibold">Kelola Guru</a>
                    <a href="{{ route('kelas.index') }}" class="block p-4 bg-gray-100 hover:bg-yellow-100 rounded text-center font-semibold">Kelola Kelas</a>
                    <a href="{{ route('pengumuman.index') }}" class="block p-4 bg-gray-100 hover:bg-red-100 rounded text-center font-semibold">Pengumuman</a>
                </div>
            </div>

            {{-- ========================================== --}}
            {{-- TAMPILAN UNTUK KEPALA MADRASAH             --}}
            {{-- ========================================== --}}
            @elseif(Auth::user()->role == 'kepala_madrasah')
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-indigo-500 p-6 rounded-lg shadow text-white">
                    <h3 class="text-lg font-bold">Total Siswa Aktif</h3>
                    <p class="text-3xl">{{ \App\Models\Siswa::count() }}</p>
                </div>
                <div class="bg-teal-500 p-6 rounded-lg shadow text-white">
                    <h3 class="text-lg font-bold">Total Tenaga Pendidik</h3>
                    <p class="text-3xl">{{ \App\Models\Guru::count() }}</p>
                </div>
                <div class="bg-orange-500 p-6 rounded-lg shadow text-white">
                    <h3 class="text-lg font-bold">Total Rombel/Kelas</h3>
                    <p class="text-3xl">{{ \App\Models\Kelas::count() }}</p>
                </div>
            </div>
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="font-bold text-lg mb-4 text-gray-800">Laporan & Statistik Manajerial</h3>
                <p class="text-gray-600 mb-4">Selamat datang <strong>Kepala Madrasah</strong>. Berikut adalah akses pantauan untuk pengambilan kebijakan madrasah.</p>
                
                <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <a href="{{ route('guru.index') }}" class="block p-4 bg-blue-50 hover:bg-blue-100 border border-blue-200 rounded-lg">
                        <h4 class="font-bold text-blue-700">Pantau Kinerja Guru</h4>
                        <p class="text-sm text-gray-600 mt-1">Lihat laporan rekapitulasi input nilai mata pelajaran oleh masing-masing guru.</p>
                    </a>
                    <a href="{{ route('siswa.index') }}" class="block p-4 bg-green-50 hover:bg-green-100 border border-green-200 rounded-lg">
                        <h4 class="font-bold text-green-700">Statistik Perkembangan Siswa</h4>
                        <p class="text-sm text-gray-600 mt-1">Lihat grafik dan rata-rata nilai siswa secara keseluruhan per kelas/angkatan.</p>
                    </a>
                </div>
            </div>

            {{-- ========================================== --}}
            {{-- TAMPILAN UNTUK GURU                        --}}
            {{-- ========================================== --}}
            @elseif(Auth::user()->role == 'guru')
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="font-bold text-lg mb-4">Panel Guru</h3>
                <p>Halo Guru <strong>{{ Auth::user()->name }}</strong>,</p>
                <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <a href="{{ route('nilai-mapel.index') }}" class="block p-4 bg-gray-100 hover:bg-gray-200 rounded border-l-4 border-blue-500">
                        <h4 class="font-bold">Input Nilai Siswa</h4>
                        <p class="text-sm text-gray-500">Kelola dan masukkan nilai mata pelajaran siswa.</p>
                    </a>
                    <a href="{{ route('agenda.index') }}" class="block p-4 bg-gray-100 hover:bg-gray-200 rounded border-l-4 border-green-500">
                        <h4 class="font-bold">Kelola Agenda</h4>
                        <p class="text-sm text-gray-500">Buat atau lihat agenda kegiatan sekolah.</p>
                    </a>
                </div>
            </div>

            {{-- ========================================== --}}
            {{-- TAMPILAN UNTUK SISWA                       --}}
            {{-- ========================================== --}}
            @elseif(Auth::user()->role == 'siswa')
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="font-bold text-lg mb-2">Dashboard Siswa</h3>
                <p>Selamat datang, <strong>{{ Auth::user()->name }}</strong>.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-t-4 border-blue-500">
                    <h4 class="font-bold mb-2">Cek Nilai Anda</h4>
                    <p class="text-sm text-gray-600 mb-4">Lihat rekapitulasi nilai dari mata pelajaran yang telah diinput oleh guru.</p>
                    <a href="{{ route('nilai-mapel.index') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                        Lihat Nilai
                    </a>
                </div>
                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-t-4 border-yellow-500">
                    <h4 class="font-bold mb-2">Pengumuman & Agenda</h4>
                    <p class="text-sm text-gray-600 mb-4">Pastikan Anda tidak ketinggalan informasi dan jadwal kegiatan sekolah terbaru.</p>
                    <div class="flex space-x-2">
                        <a href="{{ route('pengumuman.index') }}" class="inline-flex items-center px-4 py-2 bg-yellow-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-700">
                            Pengumuman
                        </a>
                        <a href="{{ route('agenda.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                            Agenda
                        </a>
                    </div>
                </div>
            </div>

            {{-- ========================================== --}}
            {{-- TAMPILAN UNTUK ORANG TUA / WALI MURID      --}}
            {{-- ========================================== --}}
            @elseif(Auth::user()->role == 'orangtua')
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="font-bold text-lg mb-2 text-purple-800">Dashboard Pengawasan Akademik</h3>
                <p>Selamat datang, Bapak/Ibu <strong>{{ Auth::user()->name }}</strong>.</p>
                <p class="text-sm text-gray-500 mt-1">Anda berada di portal orang tua untuk memantau aktivitas dan perkembangan akademik anak Anda.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-t-4 border-purple-500">
                    <h4 class="font-bold text-purple-700 mb-2">Pantau Nilai Ujian</h4>
                    <p class="text-sm text-gray-600 mb-4">Akses dan lihat secara transparan rekap nilai harian, UTS, maupun UAS yang telah diberikan oleh wali kelas/guru mata pelajaran.</p>
                    <a href="{{ route('nilai-mapel.index') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-purple-700">
                        Cek Laporan Nilai
                    </a>
                </div>
                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-t-4 border-teal-500">
                    <h4 class="font-bold text-teal-700 mb-2">Informasi & Pengumuman Sekolah</h4>
                    <p class="text-sm text-gray-600 mb-4">Lihat pengumuman resmi terbaru, jadwal kegiatan, hari libur, atau surat edaran dari pihak madrasah.</p>
                    <a href="{{ route('pengumuman.index') }}" class="inline-flex items-center px-4 py-2 bg-teal-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-teal-700">
                        Lihat Pengumuman
                    </a>
                </div>
            </div>

            {{-- ========================================== --}}
            {{-- JIKA ROLE TIDAK DIKENALI                   --}}
            {{-- ========================================== --}}
            @else
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-red-500">
                <p class="text-red-500 font-bold">Role "{{ Auth::user()->role }}" tidak dikenali. Silahkan hubungi administrator.</p>
            </div>
            @endif

        </div>
    </div>
</x-dashboard-layout>