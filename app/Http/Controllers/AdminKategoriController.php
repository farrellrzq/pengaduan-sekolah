<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;

class AdminKategoriController extends Controller
{

    public function index()
    {
        $kategori = Kategori::all();
        return view('admin.kategori.index', compact('kategori'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'ket_kategori' => 'required|max:30'
        ]);

        Kategori::create([
            'ket_kategori' => $request->ket_kategori
        ]);

        return back()->with('success','Kategori berhasil ditambahkan');
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'ket_kategori' => 'required|max:30'
        ]);

        $kategori = Kategori::findOrFail($id);

        $kategori->update([
            'ket_kategori' => $request->ket_kategori
        ]);

        return back()->with('success','Kategori berhasil diupdate');
    }

    public function destroy($id)
    {
        Kategori::findOrFail($id)->delete();

        return back()->with('success','Kategori berhasil dihapus');
    }
}
