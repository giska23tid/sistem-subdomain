<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\LaporanMonitoring;
use App\Models\Monitoring;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanMonitoringController extends Controller
{
    // Menampilkan halaman riwayat laporan.
    public function index()
    {
        $laporans = LaporanMonitoring::latest()->get();

        return view('petugas.laporan-monitoring', compact('laporans'));
    }

    // Membuat laporan PDF berdasarkan rentang tanggal monitoring.
    public function downloadBaru(Request $request)
    {
        $validated = $request->validate([
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => [
                'required',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
        ], [
            'tanggal_mulai.required' => 'Tanggal mulai wajib dipilih.',
            'tanggal_mulai.date' => 'Tanggal mulai tidak valid.',
            'tanggal_selesai.required' => 'Tanggal akhir wajib dipilih.',
            'tanggal_selesai.date' => 'Tanggal akhir tidak valid.',
            'tanggal_selesai.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal mulai.',
        ]);

        $tanggalMulai = $validated['tanggal_mulai'];
        $tanggalSelesai = $validated['tanggal_selesai'];

        // Mengambil seluruh catatan monitoring yang tanggalnya berada
        // di antara tanggal mulai dan tanggal selesai yang dipilih.
        $monitorings = Monitoring::with([
            'subdomain.opd',
            'petugas',
        ])
            ->whereBetween('tanggal_monitoring', [
                $tanggalMulai,
                $tanggalSelesai,
            ])
            ->orderBy('tanggal_monitoring')
            ->orderBy('id')
            ->get();

        // Menyimpan snapshot agar PDF lama tetap dapat diunduh kembali
        // meskipun data monitoring berubah setelah laporan diterbitkan.
        $dataMonitoring = $monitorings->map(function ($monitoring) {
            $subdomain = $monitoring->subdomain;

            return [
                'opd' => $subdomain->opd->nama_opd ?? '-',
                'domain' => $subdomain->nama_subdomain ?? '-',
                'status' => $subdomain
                    ? ucfirst($subdomain->status)
                    : '-',
                'hasil_monitoring' => ucfirst(
                    $monitoring->status_pemeriksaan
                ),
                'tanggal_monitoring' => $monitoring->tanggal_monitoring
                    ? $monitoring->tanggal_monitoring->format('d-m-Y')
                    : '-',
                'catatan' => $monitoring->catatan ?: '-',
                'petugas' => $monitoring->petugas->name ?? '-',
            ];
        })->values()->all();

        $total = count($dataMonitoring);
        $aktif = $monitorings->where('status_pemeriksaan', 'aktif')->count();
        $nonaktif = $monitorings->where('status_pemeriksaan', 'nonaktif')->count();
        $tanggalCetak = now();

        $laporan = LaporanMonitoring::create([
            'nama_laporan' => 'Laporan Monitoring Subdomain - ' .
                date('d-m-Y', strtotime($tanggalMulai)) . ' s.d. ' .
                date('d-m-Y', strtotime($tanggalSelesai)),
            'tanggal_laporan' => $tanggalCetak->toDateString(),
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_selesai' => $tanggalSelesai,
            'total_subdomain' => $total,
            'subdomain_aktif' => $aktif,
            'subdomain_nonaktif' => $nonaktif,
            'data_subdomain' => $dataMonitoring,
        ]);

        return $this->buatPdf($laporan);
    }

    // Mengunduh kembali laporan berdasarkan snapshot yang tersimpan.
    public function downloadUlang($id)
    {
        $laporan = LaporanMonitoring::findOrFail($id);

        return $this->buatPdf($laporan);
    }

    // Membuat PDF dari data laporan yang sudah disimpan.
    private function buatPdf($laporan)
    {
        $pdf = Pdf::loadView('petugas.laporan-monitoring-pdf', [
            'subdomains' => $laporan->data_subdomain ?? [],
            'total' => $laporan->total_subdomain,
            'aktif' => $laporan->subdomain_aktif,
            'nonaktif' => $laporan->subdomain_nonaktif,
            'tanggal' => $laporan->created_at
                ? $laporan->created_at->format('d-m-Y')
                : now()->format('d-m-Y'),
            'tanggalMulai' => $laporan->tanggal_mulai,
            'tanggalSelesai' => $laporan->tanggal_selesai,
        ])->setPaper('a4', 'portrait');

        return $pdf->download(
            'Laporan-Monitoring-' . $laporan->id . '.pdf'
        );
    }
}
