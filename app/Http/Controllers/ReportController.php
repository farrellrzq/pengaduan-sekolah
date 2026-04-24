<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\InputLaporan;
use App\Models\Kategori;
use App\Models\Laporan;

class ReportController extends Controller
{
    public function create(Request $request)
    {
        $kategori = Kategori::all();

        $user = Auth::user();
        $nis = $user->nis;

        $query = Laporan::with(['inputLaporan', 'kategori'])
            ->whereHas('inputLaporan', function ($q) use ($nis) {
                $q->where('nis', $nis);
            });

        if ($request->search) {
            $query->whereHas('inputLaporan', function ($q) use ($request) {
                $q->where('ket', 'like', '%' . $request->search . '%');
            });
        }

        $laporanUser = $query->latest()->paginate(5);

        return view('siswa.form', compact('kategori', 'laporanUser'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'id_kategori' => 'required',
            'lokasi' => 'required',
            'ket' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $user = Auth::user();
        $siswa = $user->siswa;
        $path = null;

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('laporan', 'public');
        }

        $input = InputLaporan::create([
            'nis' => $siswa->nis,
            'id_kategori' => $request->id_kategori,
            'lokasi' => $request->lokasi,
            'ket' => $request->ket,
            'foto' => $path
        ]);

        Laporan::create([
            'id_pelaporan' => $input->id_pelaporan,
            'id_kategori' => $request->id_kategori,
            'status' => 'Menunggu'
        ]);

        return back()->with('success', 'Laporan berhasil dikirim');
    }

    public function cek(Request $request)
    {
        if ($request->has('nis') && $request->nis != null) {
            session(['nis' => $request->nis]);
        }

        $nis = session('nis');

        if (!$nis) {
            return redirect('/cek-laporan')->with('error', 'Masukkan NIS dulu');
        }

        $laporan = InputLaporan::with(['laporan', 'kategori', 'siswa'])
            ->where('nis', $nis)
            ->latest()
            ->paginate(3);

        return view('siswa.cek_hasil', compact('laporan'));
    }


    public function adminIndex()
    {
        $laporan = Laporan::with(['inputLaporan.siswa', 'kategori'])
            ->where('status', '!=', 'Selesai')
            ->latest()
            ->paginate(5)
            ->withQueryString();

        $totalMasuk = Laporan::count();
        $totalProses = Laporan::where('status', 'Proses')->count();
        $totalSelesai = Laporan::where('status', 'Selesai')->count();

        return view('admin.laporan.index', compact(
            'laporan',
            'totalMasuk',
            'totalProses',
            'totalSelesai'
        ));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Menunggu,Proses,Selesai',
            'feedback' => 'nullable'
        ]);

        $laporan = Laporan::findOrFail($id);
        $before = $laporan->foto_before;
        $after = $laporan->foto_after;

        if ($request->hasFile('foto_before')) {
            $before = $request->file('foto_before')->store('laporan', 'public');
        }

        if ($request->hasFile('foto_after')) {
            $after = $request->file('foto_after')->store('laporan', 'public');
        }

        $laporan->update([
            'status' => $request->status,
            'feedback' => $request->feedback,
            'foto_before' => $before,
            'foto_after' => $after
        ]);

        return back()->with('success', 'Status diupdate');
    }

    public function adminDashboard(Request $request)
    {
        $query = Laporan::with(['inputLaporan.siswa', 'kategori']);

        if ($request->tanggal) {
            $query->whereDate('created_at', $request->tanggal);
        }

        if ($request->bulan) {
            $bulan = explode('-', $request->bulan);

            $query->whereYear('created_at', $bulan[0])
                ->whereMonth('created_at', $bulan[1]);
        }

        if ($request->nis) {
            $query->whereHas('inputLaporan', function ($q) use ($request) {
                $q->where('nis', $request->nis);
            });
        }

        if ($request->kategori) {
            $query->where('id_kategori', $request->kategori);
        }

        $allData = (clone $query)->get();

        $total = $allData->count();
        $menunggu = $allData->where('status', 'Menunggu')->count();
        $proses = $allData->where('status', 'Proses')->count();
        $selesai = $allData->where('status', 'Selesai')->count();

        $latest = $query->latest()->paginate(5)->withQueryString();

        $kategori = Kategori::all();

        return view('admin.dashboard', compact(
            'total',
            'menunggu',
            'proses',
            'selesai',
            'latest',
            'kategori'
        ));
    }

    public function history(Request $request)
    {
        $query = Laporan::with([
            'inputLaporan.siswa',
            'kategori'
        ])
            ->where('status', 'Selesai');


        if ($request->tanggal) {
            $query->whereDate(
                'updated_at',
                $request->tanggal
            );
        }


        if ($request->bulan) {

            $bulan = explode('-', $request->bulan);

            $query->whereYear(
                'updated_at',
                $bulan[0]
            )->whereMonth(
                'updated_at',
                $bulan[1]
            );
        }


        if ($request->nis) {

            $query->whereHas(
                'inputLaporan',
                function ($q) use ($request) {
                    $q->where(
                        'nis',
                        $request->nis
                    );
                }
            );
        }


        if ($request->kategori) {
            $query->where(
                'id_kategori',
                $request->kategori
            );
        }


        $history = $query
            ->latest()
            ->paginate(5)
            ->withQueryString();

        $kategori = Kategori::all();

        return view(
            'admin.history.index',
            compact(
                'history',
                'kategori'
            )
        );
    }
}
