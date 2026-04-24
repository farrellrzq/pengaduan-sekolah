@extends('layouts.app')

@section('title', 'Cek Laporan')

@section('content')

    <div class="max-w-l mx-auto">

        <h2 class="text-2xl font-semibold text-gray-800 mb-6">
            Cek Detail Laporan
        </h2>


        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 p-3 rounded-lg mb-4 text-sm">
                {{ session('error') }}
            </div>
        @endif


        <div class="bg-white p-6 rounded-xl shadow">

            <form method="POST" action="{{ route('cek.laporan') }}" class="space-y-5">
                @csrf

                <a href="/form" class="text-sm text-gray-500 hover:text-gray-700">
                    ← Kembali
                </a>


                <div>
                    <label class="block text-sm font-medium text-gray-600 mb-2">
                        NIS
                    </label>

                    <input type="text" name="nis" placeholder="Masukkan NIS untuk cek laporan"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm
                       focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500
                       transition">
                </div>

                <button
                    class="w-full bg-green-600 hover:bg-green-700 text-white
                   py-2.5 rounded-lg text-sm font-medium transition">

                    Cek Detail Laporan

                </button>

            </form>

        </div>

    </div>

@endsection
