<aside class="w-72 min-h-screen bg-slate-900 text-white">

    <div class="h-16 flex items-center px-6 border-b border-slate-700">

        <h2 class="text-2xl font-bold">

            SIAKAD

        </h2>

    </div>

    <div class="mt-6 px-4 space-y-2">

        @if(auth()->user()->role=='admin')

            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 rounded-lg hover:bg-slate-700">

                Dashboard

            </a>

            <a href="{{ route('admin.users.index') }}" class="block px-4 py-3 rounded-lg hover:bg-slate-700">

                User

            </a>

            <a href="{{ route('admin.dosen.index') }}" class="block px-4 py-3 rounded-lg hover:bg-slate-700">

                Dosen

            </a>

            <a href="{{ route('admin.mahasiswa.index') }}" class="block px-4 py-3 rounded-lg hover:bg-slate-700">

                Mahasiswa

            </a>

            <a href="{{ route('admin.fakultas.index') }}" class="block px-4 py-3 rounded-lg hover:bg-slate-700">

                Fakultas

            </a>

            <a href="{{ route('admin.program-studi.index') }}" class="block px-4 py-3 rounded-lg hover:bg-slate-700">

                Program Studi

            </a>

            <a href="{{ route('admin.mata-kuliah.index') }}" class="block px-4 py-3 rounded-lg hover:bg-slate-700">

                Mata Kuliah

            </a>

            <a href="{{ route('admin.jadwal.index') }}" class="block px-4 py-3 rounded-lg hover:bg-slate-700">

                Jadwal

            </a>

            <a href="{{ route('admin.tahun-akademik.index') }}" class="block px-4 py-3 rounded-lg hover:bg-slate-700">

                Tahun Akademik

            </a>

            <a href="{{ route('admin.krs.index') }}" class="block px-4 py-3 rounded-lg hover:bg-slate-700">

                Persetujuan KRS

            </a>

        @endif

        @if(auth()->user()->role=='dosen')

            <a href="{{ route('dosen.dashboard') }}" class="block px-4 py-3 rounded-lg hover:bg-slate-700">

                Dashboard

            </a>

            <a href="{{ route('dosen.nilai.index') }}" class="block px-4 py-3 rounded-lg hover:bg-slate-700">

                Nilai

            </a>

            <a href="{{ route('dosen.presensi.index') }}" class="block px-4 py-3 rounded-lg hover:bg-slate-700">

                Presensi

            </a>

        @endif

        @if(auth()->user()->role=='mahasiswa')

            <a href="{{ route('mahasiswa.dashboard') }}" class="block px-4 py-3 rounded-lg hover:bg-slate-700">

                Dashboard

            </a>

            <a href="{{ route('mahasiswa.krs.index') }}" class="block px-4 py-3 rounded-lg hover:bg-slate-700">

                KRS

            </a>

            <a href="{{ route('mahasiswa.khs.index') }}" class="block px-4 py-3 rounded-lg hover:bg-slate-700">

                KHS

            </a>

        @endif

    </div>

</aside>