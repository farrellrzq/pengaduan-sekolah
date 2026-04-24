<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laporan;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    public function exportHistoryPdf(Request $request)
    {

        $query = Laporan::with([
            'inputLaporan.siswa',
            'kategori'
        ])->where('status', 'Selesai');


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
                    $q->where('nis', $request->nis);
                }
            );
        }


        if ($request->kategori) {
            $query->where(
                'id_kategori',
                $request->kategori
            );
        }

        $data = $query->get();

        $pdf = Pdf::loadView(
            'admin.history_pdf',
            compact('data')
        );

        return $pdf->download(
            'laporan-selesai.pdf'
        );
    }
}
