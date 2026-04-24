@extends('layouts.app')

@section('title', 'Detail Laporan')

@section('content')

    <div class="max-w-4xl mx-auto">

        <h2 class="text-2xl font-semibold text-gray-800 mb-6">
            Detail Laporan
        </h2>


        <div class="space-y-5">

            @foreach ($laporan as $lapor)
                @php
                    $urutan = str_pad($laporan->firstItem() + $loop->index, 3, '0', STR_PAD_LEFT);
                @endphp

                <div class="bg-white rounded-xl shadow p-5 border">


                    <div class="flex justify-between items-center mb-4">

                        <h3 class="font-semibold text-gray-800">
                            Laporan #{{ $urutan }}
                        </h3>

                        <span class="text-xs text-gray-500">
                            {{ $lapor->created_at->format('d M Y') }}
                        </span>

                    </div>


                    <div class="grid md:grid-cols-2 gap-6 text-sm text-gray-700">


                        <div class="space-y-2">

                            <div>
                                <p class="text-xs text-gray-500">NIS</p>
                                <p class="font-medium">{{ $lapor->nis }}</p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-500">Kelas</p>
                                <p class="font-medium">{{ $lapor->siswa->kelas ?? '-' }}</p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-500">Kategori</p>
                                <p class="font-medium">{{ $lapor->kategori->ket_kategori ?? '-' }}</p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-500">Lokasi</p>
                                <p class="font-medium">{{ $lapor->lokasi }}</p>
                            </div>

                        </div>


                        <div class="space-y-3">

                            <div>
                                <p class="text-xs text-gray-500 mb-1">Keterangan</p>
                                <p class="bg-gray-100 p-3 rounded-lg text-sm">
                                    {{ $lapor->ket }}
                                </p>
                            </div>


                            @if ($lapor->foto)
                                <div>
                                    <p class="text-xs text-gray-500 mb-1">Foto Bukti</p>

                                    <img src="{{ asset('storage/' . $lapor->foto) }}" onclick="openImage(this.src)"
                                        class="w-48 h-48 object-cover rounded-lg shadow cursor-pointer hover:opacity-80 transition">
                                </div>
                            @endif


                            <div>
                                <p class="text-xs text-gray-500 mb-1">Status</p>

                                <span
                                    class="inline-block px-3 py-1 rounded-full text-white text-xs
                            {{ $lapor->laporan->status == 'Menunggu' ? 'bg-yellow-500' : '' }}
                            {{ $lapor->laporan->status == 'Proses' ? 'bg-blue-500' : '' }}
                            {{ $lapor->laporan->status == 'Selesai' ? 'bg-green-600' : '' }}">
                                    {{ $lapor->laporan->status ?? '-' }}
                                </span>
                            </div>


                            <div>
                                <p class="text-xs text-gray-500 mb-1">Feedback</p>

                                <p class="bg-blue-50 p-3 rounded-lg text-blue-700 text-sm min-h-[50px]">
                                    {{ $lapor->laporan->feedback ?? 'Belum ada tanggapan' }}
                                </p>

                                @if ($lapor->laporan->foto_before)
                                    <p class="text-xs text-gray-500 mt-2">Before</p>
                                    <img src="{{ asset('storage/' . $lapor->laporan->foto_before) }}"
                                     onclick="openImage(this.src)"
                                     class="w-40 rounded mb-2 cursor-pointer hover:opacity-80 transition">
                                @endif

                                @if ($lapor->laporan->foto_after)
                                    <p class="text-xs text-gray-500">After</p>
                                    <img src="{{ asset('storage/' . $lapor->laporan->foto_after) }}"
                                        onclick="openImage(this.src)"
                                        class="w-40 rounded cursor-pointer hover:opacity-80 transition">
                                @endif
                            </div>

                        </div>

                    </div>

                </div>
            @endforeach

        </div>

        <div class="bg-white shadow rounded-lg px-3 py-2">
            {{ $laporan->links() }}
        </div>

        {{-- BACK --}}
        <div class="mt-8">
            <a href="/cek-laporan" class="text-sm font-medium text-red-600 hover:underline">
                ← Cek Laporan Lain
            </a>
        </div>

    </div>

    <div id="imageModal" class="fixed inset-0 bg-black bg-opacity-80 hidden items-center justify-center z-50">

        <button onclick="closeImage()" class="absolute top-5 right-5 text-white text-3xl">
            &times;
        </button>

        <img id="modalImg" class="max-w-3xl max-h-[90vh] rounded-lg shadow-lg">

    </div>
@endsection


<script>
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

    document.addEventListener('keydown', function(e) {
        if (e.key === "Escape") {
            closeImage();
        }
    });

    document.getElementById('imageModal').addEventListener('click', function() {
        closeImage();
    });

    document.getElementById('modalImg').addEventListener('click', function(e) {
        e.stopPropagation();
    });
</script>
