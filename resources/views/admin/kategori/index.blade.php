@extends('layouts.admin')

@section('title','Kelola Kategori')
@section('page_title','Kelola Kategori')

@section('content')



@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif


<div class="bg-white p-4 shadow rounded mb-6">

    <h2 class="font-semibold mb-3">
        Tambah Kategori
    </h2>

    <form method="POST" action="/admin/kategori" class="flex gap-2">
        @csrf

        <input type="text"
               name="ket_kategori"
               placeholder="Nama kategori..."
               class="border rounded px-3 py-2 flex-1"
               required>

        <button
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
            Tambah
        </button>

    </form>

</div>


<div class="bg-white shadow rounded overflow-x-auto">

<table class="w-full border text-sm">

<thead class="bg-gray-200">

<tr>
    <th class="p-2 border">No</th>
    <th class="p-2 border">Nama Kategori</th>
    <th class="p-2 border">Aksi</th>
</tr>

</thead>


<tbody>

@foreach($kategori as $k)

<tr class="hover:bg-gray-50">

    <td class="border p-2 text-center">
        {{ $loop->iteration }}
    </td>


    <td class="border p-2">

        <form method="POST"
              action="/admin/kategori/{{ $k->id_kategori }}"
              class="flex gap-2">

            @csrf

            <input type="text"
                   name="ket_kategori"
                   value="{{ $k->ket_kategori }}"
                   class="border rounded px-2 py-1 flex-1">

            <button
                class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-xs">
                Update
            </button>

        </form>

    </td>


    <td class="border p-2 text-center">

        <form method="POST"
              action="/admin/kategori/{{ $k->id_kategori }}"
              onsubmit="return confirm('Hapus kategori ini?')">

            @csrf
            @method('DELETE')

            <button
                class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs">
                Hapus
            </button>

        </form>

    </td>

</tr>

@endforeach

</tbody>

</table>

</div>


@endsection
