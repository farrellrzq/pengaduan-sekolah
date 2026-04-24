@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard')

@section('content')

    <div class="bg-white p-5 rounded-2xl shadow mb-6">

        <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">

            <div>
                <label class="text-xs text-gray-500 mb-1 block">Tanggal</label>
                <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm
                       focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>


            <div>
                <label class="text-xs text-gray-500 mb-1 block">NIS</label>
                <input type="text" name="nis" value="{{ request('nis') }}" placeholder="Cari siswa..."
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm
                       focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div>
                <label class="text-xs text-gray-500 mb-1 block">Kategori</label>
                <select name="kategori"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm
                       focus:ring-2 focus:ring-blue-500 focus:outline-none">

                    <option value="">Semua</option>

                    @foreach ($kategori as $k)
                        <option value="{{ $k->id_kategori }}"
                            {{ request('kategori') == $k->id_kategori ? 'selected' : '' }}>
                            {{ $k->ket_kategori }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="flex gap-2">

                <button
                    class="flex-1 flex items-center justify-center
bg-blue-600 hover:bg-blue-700
text-white py-2 rounded-lg transition">

                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">

                        <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                            d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />

                    </svg>

                </button>

                <a href="/admin/dashboard"
                    class="flex-1 text-center bg-gray-200 hover:bg-gray-300 text-gray-700 py-2 rounded-lg text-sm">
                    Reset
                </a>

            </div>

        </form>

    </div>


    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">

        <div class="bg-white p-4 rounded shadow text-center">
            <p class="text-gray-500">Total</p>
            <h2 class="text-2xl font-bold">{{ $total }}</h2>
        </div>

        <div class="bg-yellow-100 p-4 rounded shadow text-center">
            <p class="text-gray-600">Menunggu</p>
            <h2 class="text-2xl font-bold">{{ $menunggu }}</h2>
        </div>

        <div class="bg-blue-100 p-4 rounded shadow text-center">
            <p class="text-gray-600">Proses</p>
            <h2 class="text-2xl font-bold">{{ $proses }}</h2>
        </div>

        <div class="bg-green-100 p-4 rounded shadow text-center">
            <p class="text-gray-600">Selesai</p>
            <h2 class="text-2xl font-bold">{{ $selesai }}</h2>
        </div>

    </div>


    <div class="bg-white shadow rounded p-4">

        <h2 class="font-semibold mb-3">
            Laporan Terbaru
        </h2>

        <table class="w-full text-sm border">

            <thead class="bg-gray-200">
                <tr>
                    <th class="p-2 border">No</th>
                    <th class="p-2 border">NIS</th>
                    <th class="p-2 border">Kategori</th>
                    <th class="p-2 border">Status</th>
                    <th class="p-2 border">Tanggal</th>
                </tr>
            </thead>

            <tbody>
                @forelse($latest as $l)
                    <tr class="text-center">

                        <td class="border p-2">{{ $latest->firstItem() + $loop->index }}</td>
                        <td class="border p-2">{{ $l->inputLaporan->nis }}</td>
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
                            {{ $l->created_at->format('d/m/Y') }}
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center p-4 text-gray-500">
                            Data tidak ditemukan
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>


        <div class="bg-white rounded-lg px-3 py-2 shadow-sm mt-4">
            {{ $latest->links() }}
        </div>

    </div>


@endsection
