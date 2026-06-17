<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rpp;
use Barryvdh\DomPDF\Facade\Pdf;

class EvaluasiController extends Controller
{
    // ======================
    // HALAMAN EVALUASI
    // ======================
    public function index()
    {
        return view('evaluasi');
    }

    // ======================
    // SIMPAN + EVALUASI
    // ======================
    public function store(Request $request)
    {
        $skor = 0;
        $feedback = [];

        $tujuan = strtolower($request->tujuan_pembelajaran);
        $kegiatan = strtolower($request->kegiatan_pembelajaran);
        $penilaian = strtolower($request->penilaian);

        // Kelengkapan
        if ($tujuan)
            $skor += 5;
        else
            $feedback[] = "Tujuan belum diisi";
        if ($kegiatan)
            $skor += 5;
        else
            $feedback[] = "Kegiatan belum diisi";
        if ($penilaian)
            $skor += 5;
        else
            $feedback[] = "Penilaian belum diisi";

        // Panjang teks
        if (str_word_count($tujuan) >= 10)
            $skor += 10;
        else
            $feedback[] = "Tujuan terlalu pendek";
        if (str_word_count($kegiatan) >= 25)
            $skor += 15;
        else
            $feedback[] = "Kegiatan kurang lengkap";
        if (str_word_count($penilaian) >= 10)
            $skor += 10;
        else
            $feedback[] = "Penilaian kurang jelas";

        // Kata kunci
        if (str_contains($tujuan, 'siswa') || str_contains($tujuan, 'peserta didik'))
            $skor += 5;
        else
            $feedback[] = "Tujuan belum menyebut siswa";

        if (str_contains($tujuan, 'memahami') || str_contains($tujuan, 'menjelaskan'))
            $skor += 5;
        else
            $feedback[] = "Gunakan kata kerja operasional";

        if (str_contains($kegiatan, 'diskusi') || str_contains($kegiatan, 'praktik'))
            $skor += 10;
        else
            $feedback[] = "Tambahkan metode pembelajaran";

        if (str_contains($penilaian, 'tes') || str_contains($penilaian, 'kuis'))
            $skor += 10;
        else
            $feedback[] = "Penilaian belum jelas";

        // Penalti
        if (str_contains($tujuan, 'makan')) {
            $skor -= 20;
            $feedback[] = "Konten tidak relevan";
        }

        // Normalisasi
        $skor = max(0, min(100, $skor));

        // Kategori
        $kategori = $skor >= 80 ? 'Baik' : ($skor >= 60 ? 'Cukup' : 'Kurang');

        // Simpan
        Rpp::create([
            'user_id' => auth()->id(),
            'nama_guru' => $request->nama_guru,
            'mata_pelajaran' => $request->mata_pelajaran,
            'kelas' => $request->kelas,
            'tujuan_pembelajaran' => $tujuan,
            'kegiatan_pembelajaran' => $kegiatan,
            'penilaian' => $penilaian,
            'skor' => $skor,
            'status' => 'dievaluasi',
        ]);
        return redirect('/riwayat')
    ->with('success', 'Modul ajar berhasil dievaluasi');
    }

    // ======================
    // PDF
    // ======================
    public function exportPdf($id)
    {
        $rpp = Rpp::findOrFail($id);
        $kategori = $rpp->skor >= 80 ? 'Baik' : ($rpp->skor >= 60 ? 'Cukup' : 'Kurang');

        $pdf = Pdf::loadView('pdf.evaluasi', compact('rpp', 'kategori'));
        return $pdf->download('hasil-evaluasi-rpp.pdf');
    }

    // ======================
    // RIWAYAT
    // ======================
    public function riwayat()
    {
        $data = Rpp::latest()->get();
        return view('riwayat', compact('data'));
    }

    // ======================
    // HAPUS
    // ======================
    public function destroy($id)
    {
        Rpp::findOrFail($id)->delete();
        return redirect('/riwayat')->with('success', 'Data berhasil dihapus');
    }
}

