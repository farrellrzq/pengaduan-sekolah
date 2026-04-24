@extends('layouts.admin')

@section('title', 'Data Laporan')
@section('page_title', 'Data Laporan')

@section('content')

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif


    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">

        <div class="bg-white border rounded-lg p-4 text-center shadow-sm">
            <p class="text-gray-600">Laporan Masuk</p>
            <h2 class="text-2xl font-bold">
                {{ $totalMasuk }}
            </h2>
        </div>

        <div class="bg-blue-100 p-4 rounded shadow text-center">
            <p class="text-gray-600">Sedang Diproses</p>
            <h2 class="text-2xl font-bold">
                {{ $totalProses }}
            </h2>
        </div>

        <div class="bg-green-50 border rounded-lg p-4 text-center shadow-sm">
            <p class="text-gray-600 ">Laporan Selesai</p>
            <h2 class="text-2xl font-bold">
                {{ $totalSelesai }}
            </h2>
        </div>

    </div>

    <div class="bg-white shadow rounded p-4">

        <h2 class="font-semibold mb-3 p-4">
            Data Laporan Siswa
        </h2>

        <table class="w-full text-sm border">

            <thead class="bg-gray-200">
                <tr>
                    <th class="p-2 border">No</th>
                    <th class="p-2 border">NIS</th>
                    <th class="p-2 border">Kelas</th>
                    <th class="p-2 border">Kategori</th>
                    <th class="p-2 border">Status</th>
                    <th class="p-2 border">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($laporan as $l)
                    <tr class="hover:bg-gray-50 text-center">

                        <td class="border p-2">{{ $laporan->firstItem() + $loop->index }}</td>
                        <td class="border p-2">{{ $l->inputLaporan->nis }}</td>
                        <td class="border p-2">{{ $l->inputLaporan->siswa->kelas }}</td>
                        <td class="border p-2">{{ $l->kategori->ket_kategori }}</td>

                        <td class="border p-2">
                            <span
                                class="px-2 py-1 rounded text-white text-xs
                        {{ $l->status == 'Menunggu' ? 'bg-yellow-500' : '' }}
                        {{ $l->status == 'Proses' ? 'bg-blue-500' : '' }}
                        {{ $l->status == 'Selesai' ? 'bg-green-600' : '' }}">
                                {{ $l->status }}
                            </span>
                        </td>

                        <td class="border p-2">
                            <button onclick='openModal(@json($l))'
                                class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">
                                Detail
                            </button>
                        </td>

                    </tr>
                @endforeach
            </tbody>

        </table>

        <div class="bg-white rounded-lg px-3 py-2 shadow-sm mt-4">
            {{ $laporan->links() }}
        </div>

    </div>


    <div id="modal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">

        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-5 max-h-[90vh] overflow-y-auto">

            <div class="flex justify-between items-center mb-4 border-b pb-3">
                <h2 class="text-lg font-semibold text-gray-800">
                    Detail Laporan
                </h2>

                <button onclick="closeModal()" class="text-gray-400 hover:text-red-500 text-xl">
                    ×
                </button>
            </div>


            <div class="space-y-4 text-sm text-gray-700">

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <p class="text-gray-500 text-xs">NIS</p>
                        <p id="m_nis" class="font-medium"></p>
                    </div>

                    <div>
                        <p class="text-gray-500 text-xs">Kelas</p>
                        <p id="m_kelas" class="font-medium"></p>
                    </div>

                    <div>
                        <p class="text-gray-500 text-xs">Kategori</p>
                        <p id="m_kategori" class="font-medium"></p>
                    </div>

                    <div>
                        <p class="text-gray-500 text-xs">Lokasi</p>
                        <p id="m_lokasi" class="font-medium"></p>
                    </div>
                </div>


                <div>
                    <p class="text-gray-500 text-xs mb-1">Keterangan</p>
                    <p id="m_ket" class="bg-gray-100 p-3 rounded-lg text-sm"></p>
                </div>


                <div>
                    <p class="text-gray-500 text-xs mb-1">Foto Bukti</p>
                    <div id="m_foto" class="flex justify-center"></div>
                </div>

            </div>


            <form id="formUpdate" method="POST" class="mt-5 space-y-3 border-t pt-4" enctype="multipart/form-data">
                @csrf

                <div>
                    <label class="text-xs text-gray-500">Status</label>
                    <select name="status" id="m_status"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm
                           focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="Menunggu">Menunggu</option>
                        <option value="Proses">Proses</option>
                        <option value="Selesai">Selesai</option>
                    </select>
                </div>


                <div>
                    <label class="text-xs text-gray-500">Feedback</label>
                    <input type="text" name="feedback" id="m_feedback"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm
                           focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        placeholder="Masukkan feedback...">
                </div>

                <div>
                    <label class="text-xs text-gray-500">Foto Before</label>
                    <input type="file" name="foto_before" class="w-full border px-2 py-1 text-sm rounded">
                </div>

                <div>
                    <label class="text-xs text-gray-500">Foto After</label>
                    <input type="file" name="foto_after" class="w-full border px-2 py-1 text-sm rounded">
                </div>

                <button
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg text-sm font-medium transition">
                    Simpan Perubahan
                </button>

            </form>

            <div id="imageModal" class="fixed inset-0 bg-black bg-opacity-80 hidden items-center justify-center z-[999]">

                <button onclick="closeImage()" class="absolute top-5 right-5 text-white text-3xl">
                    &times;
                </button>

                <img id="modalImg" class="max-w-3xl max-h-[90vh] rounded-lg shadow-lg">
            </div>

        </div>
    </div>


    <script>
        function openModal(data) {

            document.getElementById('modal').classList.remove('hidden');

            document.getElementById('m_nis').innerText = data.input_laporan.nis;
            document.getElementById('m_kelas').innerText = data.input_laporan.siswa.kelas;
            document.getElementById('m_kategori').innerText = data.kategori.ket_kategori;
            document.getElementById('m_lokasi').innerText = data.input_laporan.lokasi;
            document.getElementById('m_ket').innerText = data.input_laporan.ket;

            document.getElementById('m_status').value = data.status;
            document.getElementById('m_feedback').value = data.feedback ?? '';

            // FOTO
            if (data.input_laporan.foto) {
                document.getElementById('m_foto').innerHTML =
                    `<img src="/storage/${data.input_laporan.foto}"
          onclick="openImage(this.src)"
          class="w-48 h-48 object-cover rounded-lg shadow cursor-pointer hover:opacity-80 transition">`;
            } else {
                document.getElementById('m_foto').innerHTML =
                    `<p class="text-gray-400 text-sm">Tidak ada foto</p>`;
            }

            document.getElementById('formUpdate').action =
                `/admin/laporan/${data.id}`;
        }


        function closeModal() {
            document.getElementById('modal').classList.add('hidden');
        }

        function openImage(src) {
            const modal = document.getElementById('imageModal');
            const img = document.getElementById('modalImg');

            img.src = src;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeImage() {
            const modal = document.getElementById('imageModal');

            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.getElementById('imageModal').addEventListener('click', function() {
            closeImage();
        });

        document.getElementById('modalImg').addEventListener('click', function(e) {
            e.stopPropagation();
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === "Escape") {
                closeImage();
            }
        });
    </script>

@endsection
