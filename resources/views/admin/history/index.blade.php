@extends('layouts.admin')

@section('title', 'History Laporan')
@section('page_title', 'History Laporan')

@section('content')

    <h2 class="text-xl font-bold mb-4">
        Data Laporan Selesai
    </h2>

    <div class="bg-white rounded-2xl shadow p-5 mb-6">

        <form method="GET" class="grid md:grid-cols-5 gap-4 items-end">

            <div>
                <label class="block text-xs text-gray-500 mb-1">
                    Tanggal
                </label>

                <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                    class="w-full border rounded-xl px-3 py-2 text-sm">
            </div>



            <div>
                <label class="block text-xs text-gray-500 mb-1">
                    NIS
                </label>

                <input type="text" name="nis" value="{{ request('nis') }}" placeholder="Cari NIS..."
                    class="w-full border rounded-xl px-3 py-2 text-sm">
            </div>



            <div>
                <label class="block text-xs text-gray-500 mb-1">
                    Kategori
                </label>

                <select name="kategori" class="w-full border rounded-xl px-3 py-2 text-sm">

                    <option value="">
                        Semua
                    </option>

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
                    class="w-10 h-10 flex items-center justify-center
                        bg-blue-600 hover:bg-blue-700
                        text-white rounded-lg transition">

                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">

                        <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                            d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />

                    </svg>

                </button>

                <a href="/admin/history" class="bg-gray-200 px-5 py-2 rounded-xl">
                    Reset
                </a>

            </div>
            <div class="flex gap-2">
                <a href="{{ url('/admin/history/pdf?' . http_build_query(request()->query())) }}"
                    class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-xl shadow-sm transition">

                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-5 h-5">

                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375H14.25V6.375A2.625 2.625 0 0 0 11.625 3.75H6.75A2.25 2.25 0 0 0 4.5 6v12A2.25 2.25 0 0 0 6.75 20.25h10.5A2.25 2.25 0 0 0 19.5 18v-3.75ZM15 17.25h.008v.008H15v-.008Zm-3 0h.008v.008H12v-.008Zm-3 0h.008v.008H9v-.008Z" />

                    </svg>

                    Export PDF

                </a>
            </div>

        </form>

    </div>

    <div class="bg-white shadow rounded overflow-x-auto">

        <table class="w-full text-sm border">

            <thead class="bg-gray-200">
                <tr>
                    <th class="p-2 border">No</th>
                    <th class="p-2 border">NIS</th>
                    <th class="p-2 border">Kelas</th>
                    <th class="p-2 border">Kategori</th>
                    <th class="p-2 border">Lokasi</th>
                    <th class="p-2 border">Status</th>
                    <th class="p-2 border">Feedback</th>
                    <th class="p-2 border">Tanggal</th>
                </tr>
            </thead>

            <tbody>

                @forelse($history as $h)
                    <tr class="text-center">

                        <td class="border p-2">{{ $history->firstItem() + $loop->index }}</td>

                        <td class="border p-2">{{ $h->inputLaporan->nis }}</td>

                        <td class="border p-2">
                            {{ $h->inputLaporan->siswa->kelas ?? '-' }}
                        </td>

                        <td class="border p-2">
                            {{ $h->kategori->ket_kategori }}
                        </td>

                        <td class="border p-2">
                            {{ $h->inputLaporan->lokasi }}
                        </td>

                        <td class="border p-2">
                            <span class="bg-green-600 text-white px-2 py-1 rounded text-xs">
                                Selesai
                            </span>
                        </td>

                        <td class="border p-2">
                            {{ $h->feedback ?? '-' }}
                        </td>

                        <td class="border p-2">
                            {{ $h->updated_at->format('d/m/Y') }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="text-center p-4 text-gray-500">
                            Belum ada laporan selesai
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>
        <div class="bg-white rounded-lg px-3 py-2 shadow-sm mt-4">
            {{ $history->links() }}
        </div>
    </div>

@endsection
