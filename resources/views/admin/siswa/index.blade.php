@extends('layouts.admin')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Kelola Data Siswa</h1>

    <!-- BUTTON TAMBAH -->
    <div class="flex gap-3 mb-6">
        <button onclick="openAddModal()" class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700">
            + Tambah Siswa
        </button>

        <button onclick="openImportModal()" class="bg-green-600 text-white px-4 py-2 rounded-lg shadow hover:bg-green-700">
            Import Data Siswa
        </button>
    </div>

    <!-- TABLE -->
    <div class="bg-white p-6 rounded-xl shadow">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b bg-gray-100 text-gray-600">
                    <th class="p-3">#</th>
                    <th class="p-3">NIS</th>
                    <th class="p-3">Nama</th>
                    <th class="p-3">Kelas</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($siswa as $i => $row)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3">{{ $i + 1 }}</td>
                        <td class="p-3">{{ $row->nisn }}</td>
                        <td class="p-3">{{ $row->nama_siswa }}</td>
                        <td class="p-3">{{ $row->kelas }}</td>

                        <td class="p-3 text-center space-x-3">
                            <button onclick="openEditModal({{ $row }})"
                                class="text-blue-600 hover:underline">Edit</button>

                            <button onclick="deleteSiswa({{ $row->id }})"
                                class="text-red-600 hover:underline">Hapus</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $siswa->links() }}
    </div>

    <!-- MODAL ADD -->
    <div id="addModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">
        <div class="bg-white w-96 p-6 rounded-xl shadow-lg">
            <h2 class="text-xl font-bold mb-4">Tambah Siswa</h2>

            <form action="{{ route('siswa.store') }}" method="POST">
                @csrf

                <label class="block">NIS</label>
                <input type="text" name="nisn" class="w-full border rounded p-2 mb-3">

                <label class="block">Nama Siswa</label>
                <input type="text" name="nama_siswa" class="w-full border rounded p-2 mb-3">

                <label class="block">Kelas</label>
                <input type="text" name="kelas" class="w-full border rounded p-2 mb-4">

                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeAddModal()" class="px-4 py-2 rounded bg-gray-200">Batal</button>
                    <button class="px-4 py-2 rounded bg-blue-600 text-white">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT -->
    <div id="editModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">
        <div class="bg-white w-96 p-6 rounded-xl shadow-lg">
            <h2 class="text-xl font-bold mb-4">Edit Siswa</h2>

            <form id="editForm" method="POST">
                @csrf
                @method('POST')

                <label class="block">NIS</label>
                <input id="editNis" type="text" name="nisn" class="w-full border rounded p-2 mb-3">

                <label class="block">Nama Siswa</label>
                <input id="editNama" type="text" name="nama_siswa" class="w-full border rounded p-2 mb-3">

                <label class="block">Kelas</label>
                <input id="editKelas" type="text" name="kelas" class="w-full border rounded p-2 mb-4">

                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 rounded bg-gray-200">Batal</button>
                    <button class="px-4 py-2 rounded bg-blue-600 text-white">Update</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL IMPORT -->
    <div id="importModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">
        <div class="bg-white w-96 p-6 rounded-xl shadow-lg">
            <h2 class="text-xl font-bold mb-4">Import Data Siswa</h2>

            <form action="{{ route('siswa.import') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <label class="block mb-2">Pilih File Excel (.xlsx)</label>
                <input type="file" name="file" accept=".xlsx" required class="w-full border rounded p-2 mb-4">

                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeImportModal()" class="px-4 py-2 rounded bg-gray-200">Batal</button>
                    <button class="px-4 py-2 rounded bg-green-600 text-white">Import</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        /* ADD MODAL */
        function openAddModal() {
            toggleModal("addModal", true);
        }

        function closeAddModal() {
            toggleModal("addModal", false);
        }

        /* EDIT MODAL */
        function openEditModal(data) {
            toggleModal("editModal", true);

            document.getElementById("editNis").value = data.nisn;
            document.getElementById("editNama").value = data.nama_siswa;
            document.getElementById("editKelas").value = data.kelas;

            document.getElementById("editForm").action = "/admin/siswa/update/" + data.id;
        }

        function closeEditModal() {
            toggleModal("editModal", false);
        }

        /* IMPORT MODAL */
        function openImportModal() {
            toggleModal("importModal", true);
        }

        function closeImportModal() {
            toggleModal("importModal", false);
        }

        /* GENERAL TOGGLE */
        function toggleModal(id, show) {
            const el = document.getElementById(id);
            if (show) {
                el.classList.remove("hidden");
                el.classList.add("flex");
            } else {
                el.classList.add("hidden");
                el.classList.remove("flex");
            }
        }

        /* DELETE */
        function deleteSiswa(id) {
            Swal.fire({
                title: "Yakin ingin hapus?",
                text: "Data tidak dapat dikembalikan!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#dc2626",
                cancelButtonColor: "#6b7280",
                confirmButtonText: "Ya, hapus!"
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location = "/admin/siswa/delete/" + id;
                }
            });
        }
    </script>

    @if (session('success'))
        <script>
            Swal.fire("Berhasil!", "{{ session('success') }}", "success");
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire("Gagal!", "{{ session('error') }}", "error");
        </script>
    @endif
@endsection
