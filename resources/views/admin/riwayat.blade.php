@extends('layouts.admin')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Riwayat Absensi</h1>

    <!-- FILTER AREA -->
    <form method="GET" class="bg-white p-4 mb-5 rounded-xl shadow flex flex-wrap gap-3 items-end">

        <!-- Filter Nama -->
        <div>
            <label class="block text-sm text-gray-600">Cari Nama</label>
            <input type="text" name="search" value="{{ request('search') }}" class="border p-2 rounded w-64"
                placeholder="Cari siswa...">
        </div>

        <!-- Filter Tanggal -->
        <div>
            <label class="block text-sm text-gray-600">Tanggal</label>
            <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="border p-2 rounded">
        </div>

        <button class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700">
            Filter
        </button>

        <a href="{{ route('admin.history') }}"
            class="bg-gray-300 text-gray-800 px-4 py-2 rounded-lg shadow hover:bg-gray-400">
            Reset
        </a>
    </form>

    <!-- TABLE -->
    <div class="bg-white p-5 rounded-xl shadow">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b bg-gray-100 text-gray-600">
                    <th class="p-3">#</th>
                    <th class="p-3">Nama</th>
                    <th class="p-3">Kelas</th>
                    <th class="p-3">Tanggal</th>
                </tr>
            </thead>

            <tbody>
                @forelse($absen as $i => $row)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3">{{ $absen->firstItem() + $i }}</td>

                        <td class="p-3 font-medium">
                            {{ $row->siswa->nama_siswa }}
                        </td>

                        <td class="p-3">
                            {{ $row->siswa->kelas }}
                        </td>



                        <td class="p-3">
                            {{ $row->created_at ? $row->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') : '-' }}
                        </td>


                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-4 text-center text-gray-500">
                            Tidak ada riwayat absen ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- PAGINATION -->
    <div class="mt-4">
        {{ $absen->links() }}
    </div>
@endsection
