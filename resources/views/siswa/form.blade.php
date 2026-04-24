@extends('layouts.app')

@section('title', 'Form Laporan')

@section('content')

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <h2 class="text-2xl font-semibold mb-6 text-gray-800">
        Sampaikan Laporan
    </h2>

    <form method="POST" action="/lapor" enctype="multipart/form-data" class="bg-white p-6 rounded-xl shadow space-y-5">
        @csrf


        {{-- KATEGORI --}}
        <div>
            <label class="block text-sm font-medium text-gray-600 mb-2">
                Kategori Laporan
            </label>

            <div class="relative">

                <select name="id_kategori" required
                    class="w-full appearance-none rounded-xl border border-gray-300
                   bg-white px-4 py-2.5 pr-10 text-sm text-gray-700
                   shadow-sm

                   hover:border-gray-400
                   focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500
                   transition">

                    <option value="">Pilih kategori...</option>

                    @foreach ($kategori as $k)
                        <option value="{{ $k->id_kategori }}">
                            {{ $k->ket_kategori }}
                        </option>
                    @endforeach

                </select>

                {{-- ICON --}}
                <div class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>

            </div>
        </div>


        {{-- LOKASI --}}
        <div>
            <label class="block text-sm font-medium text-gray-600 mb-2">
                Lokasi Kejadian
            </label>

            <input type="text" name="lokasi" placeholder="Contoh: Lab Komputer"
                class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm
               focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500
               transition"
                required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-600 mb-2">
                Upload Foto Bukti
            </label>

            <input type="file" name="foto"
                class="w-full border border-gray-300 rounded-xl px-3 py-2 text-sm
               file:bg-green-600 file:text-white file:px-3 file:py-1 file:rounded
               file:border-0 hover:file:bg-green-700 transition">
        </div>

        {{-- KETERANGAN --}}
        <div>
            <label class="block text-sm font-medium text-gray-600 mb-2">
                Uraian Laporan
            </label>

            <textarea name="ket" rows="4" placeholder="Jelaskan masalah yang terjadi..."
                class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm
               focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500
               transition resize-none"
                required></textarea>
        </div>



        <div class="flex items-center justify-between pt-4 border-t">

            <div>

                @auth
                    <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white
                       px-5 py-2 rounded-lg text-sm font-medium transition">
                        Kirim Laporan
                    </button>
                @endauth

                @guest
                    <a href="/login" onclick="alert('Login dulu woi')"
                        class="bg-green-600 hover:bg-green-700 text-white
                      px-5 py-2 rounded-lg text-sm font-medium transition inline-block">
                        Kirim Laporan
                    </a>
                @endguest

            </div>

            {{-- KANAN: CEK --}}
            <a href="/cek-laporan" class="text-sm font-medium text-green-600 hover:underline">
                Cek Status →
            </a>

        </div>

    </form>

    <button onclick="toggleChat()"
        class="fixed bottom-6 right-6
bg-blue-600 text-white
w-14 h-14 rounded-full shadow-xl z-40">
        💬
    </button>


    <div id="chatIntro" class="hidden fixed bottom-24 right-6 w-80 bg-white rounded-2xl shadow-2xl">

        <div class="p-6">

            <h2 class="text-2xl font-semibold text-blue-500 mb-2">
                Live Chat
            </h2>

            <p class="text-sm text-gray-500 mb-6">
                Isi data sebelum memulai chat
            </p>


            <input id="chatName" type="text" placeholder="Masukkan nama anda"
                class="w-full mb-4 border rounded-xl px-4 py-3">

            <input value="{{ auth()->user()->nis }}" readonly class="w-full mb-6 border rounded-xl px-4 py-3">


            <button onclick="startChat()" class="w-full bg-blue-500 text-white py-3 rounded-xl">
                Start Chat
            </button>

        </div>

    </div>

    <h3 class="font-semibold mt-6 mb-3 text-gray-700">
        Laporan Anda

        <form method="GET" class="flex items-center max-w-sm mx-auto space-x-2 mb-4">

            <label for="simple-search" class="sr-only">Search</label>

            <div class="relative w-full">

                <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                            d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                    </svg>
                </div>


                <input type="text" name="search" id="simple-search" value="{{ request('search') }}"
                    placeholder="Cari laporan..."
                    class="w-full pl-9 pr-3 py-2.5 border border-gray-300 rounded-lg text-sm
                      focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <button type="submit"
                class="inline-flex items-center justify-center text-white
               bg-blue-600 hover:bg-blue-700
               rounded-lg w-10 h-10 transition">

                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                        d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                </svg>

            </button>

        </form>
    </h3>

    @forelse($laporanUser as $a)
        @if (in_array($a->status, ['Menunggu', 'Proses', 'Selesai']))
            @php
                $status = $a->status;
            @endphp

            <div onclick='openDetail(@json($a))'
                class="bg-white border p-4 rounded-lg mb-3
                    cursor-pointer hover:shadow transition">

                <div class="flex justify-between items-center">

                    <p class="font-medium text-gray-800">
                        {{ $a->inputLaporan->ket ?? '-' }}
                    </p>

                    <span
                        class="px-2 py-1 rounded text-white text-xs
                    {{ $status == 'Menunggu' ? 'bg-yellow-500' : '' }}
                    {{ $status == 'Proses' ? 'bg-blue-500' : '' }}
                    {{ $status == 'Selesai' ? 'bg-green-600' : '' }}">

                        {{ $status }}

                    </span>

                </div>

                <p class="text-xs text-gray-500 mt-1">
                    {{ $a->created_at->format('d M Y') }}
                </p>

            </div>
        @endif

    @empty
        <p class="text-gray-500 text-sm">Tidak ada laporan</p>
    @endforelse

    <div class="mt-4">
        {{ $laporanUser->links() }}
    </div>

    <div id="detailModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm hidden items-center justify-center z-50 p-4">

        <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl overflow-hidden relative">


            <div
                class="bg-gradient-to-r from-blue-700 to-indigo-700 text-white px-6 py-4 flex justify-between items-center">

                <div>
                    <h2 class="text-lg font-semibold">
                        Detail Laporan
                    </h2>

                    <p class="text-xs text-blue-100">
                        Informasi laporan siswa
                    </p>
                </div>

                <button onclick="closeDetail()" class="text-2xl hover:text-red-200 transition">
                    &times;
                </button>

            </div>



            <div class="p-6 space-y-5 text-sm">

                <div class="grid grid-cols-2 gap-4">

                    <div class="bg-gray-50 rounded-xl p-4">
                        <p class="text-gray-400 text-xs mb-1">
                            Lokasi
                        </p>

                        <p id="d_lokasi" class="font-medium text-gray-800">
                        </p>
                    </div>


                    <div class="bg-gray-50 rounded-xl p-4">
                        <p class="text-gray-400 text-xs mb-1">
                            Status
                        </p>

                        <span id="d_status" class="inline-block px-3 py-1 rounded-full text-xs text-white">
                        </span>

                    </div>

                </div>


                <div>
                    <p class="text-gray-500 text-xs mb-2">
                        Uraian Laporan
                    </p>

                    <div id="d_ket" class="bg-blue-50 border border-blue-100 p-4 rounded-xl text-gray-700">
                    </div>
                </div>


                <div class="grid grid-cols-3 gap-4">

                    <div>
                        <p class="text-xs text-gray-500 mb-2">
                            Foto Awal
                        </p>

                        <div id="d_foto_awal" class="rounded-xl overflow-hidden border shadow-sm">
                        </div>
                    </div>


                    <div>
                        <p class="text-xs text-gray-500 mb-2">
                            Before
                        </p>

                        <div id="d_before" class="rounded-xl overflow-hidden border shadow-sm">
                        </div>
                    </div>


                    <div>
                        <p class="text-xs text-gray-500 mb-2">
                            After
                        </p>

                        <div id="d_after" class="rounded-xl overflow-hidden border shadow-sm">
                        </div>
                    </div>

                </div>

                <button onclick="closeDetail()"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-medium transition">
                    Tutup
                </button>

            </div>

        </div>
    </div>

    <div id="imageModal" class="fixed inset-0 bg-black/80 hidden items-center justify-center z-[60]">

        <button onclick="closeImage()" class="absolute top-5 right-6 text-white text-4xl">
            ×
        </button>

        <img id="modalImg" class="max-w-4xl max-h-[90vh] rounded-xl shadow-2xl">

    </div>

    <div id="chatBox" class="hidden fixed bottom-24 right-6 w-80 bg-white rounded-2xl shadow-2xl z-50 overflow-hidden">


        <div class="bg-blue-600 text-white p-4 font-semibold">
            Chat Admin
        </div>


        {{-- AREA CHAT --}}
        <div id="chatMessages" class="h-72 overflow-y-auto p-4 space-y-3">
        </div>



        {{-- TEMPLATE PERTANYAAN (dipindah ke atas input) --}}
        <div class="px-3 py-3 border-t bg-gray-50">

            <p class="text-xs text-gray-400 mb-2">
                Pertanyaan Cepat
            </p>

            <div class="flex flex-wrap gap-2">

                <button onclick="templateMsg('Cara cek status laporan?')"
                    class="text-xs bg-white border px-3 py-1 rounded-full hover:bg-blue-50">
                    Cek Status
                </button>


                <button onclick="templateMsg('Laporan saya kapan diproses?')"
                    class="text-xs bg-white border px-3 py-1 rounded-full hover:bg-blue-50">
                    Kapan Diproses?
                </button>


                <button onclick="templateMsg('Laporan saya sudah ditangani?')"
                    class="text-xs bg-white border px-3 py-1 rounded-full hover:bg-blue-50">
                    Sudah Ditangani?
                </button>

            </div>

        </div>



        {{-- INPUT CHAT --}}
        <div class="flex border-t p-3">

            <input id="chatInput" class="flex-1 border rounded-lg px-3 py-2 text-sm" placeholder="Tulis pesan...">

            <button onclick="sendChat()" class="ml-2 bg-blue-600 text-white px-4 rounded-lg">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                </svg>
            </button>

        </div>

    </div>

    </div>
    <script>
        function openDetail(data) {

            const modal = document.getElementById('detailModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            // DATA DASAR
            document.getElementById('d_ket').innerText = data.input_laporan?.ket ?? '-';
            document.getElementById('d_lokasi').innerText = data.input_laporan?.lokasi ?? '-';

            // STATUS (AMAN)
            const status = data.status ?? null;

            const statusEl = document.getElementById('d_status');
            statusEl.innerText = status ?? 'Belum diproses';
            statusEl.className = "px-2 py-1 rounded text-white text-xs";

            if (status === 'Proses') {
                statusEl.classList.add('bg-blue-500');
            } else if (status === 'Selesai') {
                statusEl.classList.add('bg-green-600');
            } else {
                statusEl.classList.add('bg-gray-400');
            }

            document.getElementById('d_foto_awal').innerHTML =
                data.input_laporan?.foto ?
                `<img
src="/storage/${data.input_laporan.foto}"
onclick="openImage(this.src)"
class="w-full h-24 object-cover rounded-lg cursor-pointer hover:scale-105 transition">` :
                '<p class="text-gray-400">-</p>';



            document.getElementById('d_before').innerHTML =
                data.foto_before ?
                `<img
src="/storage/${data.foto_before}"
onclick="openImage(this.src)"
class="w-full h-24 object-cover rounded-lg cursor-pointer hover:scale-105 transition">` :
                '<p class="text-gray-400">-</p>';



            document.getElementById('d_after').innerHTML =
                data.foto_after ?
                `<img
src="/storage/${data.foto_after}"
onclick="openImage(this.src)"
class="w-full h-24 object-cover rounded-lg cursor-pointer hover:scale-105 transition">` :
                '<p class="text-gray-400">-</p>';
        }

        function closeDetail() {
            const modal = document.getElementById('detailModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // klik luar
        document.getElementById('detailModal').addEventListener('click', function() {
            closeDetail();
        });

        // klik isi
        document.querySelector('#detailModal > div').addEventListener('click', function(e) {
            e.stopPropagation();
        });

        function openImage(src) {
            let modal = document.getElementById('imageModal');
            let img = document.getElementById('modalImg');

            img.src = src;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeImage() {
            let modal = document.getElementById('imageModal');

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

        function templateMsg(text) {
            document.getElementById('chatInput').value = text;
        }

        function sendChat() {

            let msg = document.getElementById('chatInput').value;

            fetch('/chat/send', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        message: msg
                    })
                })
                .then(() => {
                    document.getElementById('chatInput').value = '';
                    loadMessages();
                });

        }


        function loadMessages() {

            fetch('/chat/messages')
                .then(r => r.json())
                .then(data => {

                    let html = '';

                    data.forEach(m => {

                        if (m.sender_role == 'siswa') {
                            html += `
                            <div class="text-right">
                            <span class="inline-block bg-blue-600 text-white px-3 py-2 rounded-xl text-sm">
                            ${m.message}
                            </span>
                            </div>`;
                        } else {
                            html += `
                            <div>
                            <span class="inline-block bg-gray-200 px-3 py-2 rounded-xl text-sm">
                            ${m.message}
                            </span>
                            </div>`;
                        }

                    });

                    let box = document.getElementById('chatMessages');

                    box.innerHTML = html;

                    box.scrollTop = box.scrollHeight;

                });

        }

        setInterval(loadMessages, 3000);

        function toggleChat() {

            let intro = document.getElementById('chatIntro');
            let box = document.getElementById('chatBox');

            if (
                !intro.classList.contains('hidden') ||
                !box.classList.contains('hidden')
            ) {
                closeChat();
                return;
            }


            if (localStorage.getItem('chatStarted')) {
                document.getElementById('chatBox')
                    .classList.remove('hidden');

                loadMessages();
            } else {
                openPreChat();
            }

        }

        function openPreChat() {
            document.getElementById('chatIntro')
                .classList.remove('hidden');
        }

        function startChat() {

            let nama = document.getElementById('chatName').value;

            if (nama.trim() == "") {
                alert('harap isi nama terlebih dahulu');
                return;
            }

            localStorage.setItem('chatStarted', 'yes');

            document.getElementById('chatIntro')
                .classList.add('hidden');

            document.getElementById('chatBox')
                .classList.remove('hidden');

            loadMessages();

        }

        function closeChat() {

            document.getElementById('chatIntro')
                .classList.add('hidden');

            document.getElementById('chatBox')
                .classList.add('hidden');

        }
    </script>
@endsection
