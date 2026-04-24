<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laporan;

class AdminController extends Controller
{
    public function index() {
        $data = Laporan::with('inputLaporan.siswa','inputLaporan.kategori')->get();
        return view('admin.index', compact('data'));
    }

    public function update(Request $request,$id) {
        $aspirasi = Laporan::find($id);
        $aspirasi->status = $request->status;
        $aspirasi->feedback = $request->feedback;
        $aspirasi->save();

        return back();
    }
}


