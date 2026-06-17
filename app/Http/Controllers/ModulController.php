<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ModulFile;

class ModulController extends Controller
{
    // =========================
    // LIST MODUL GURU
    // =========================
    public function index()
    {
        $data = ModulFile::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('modul_saya', compact('data'));
    }

    // =========================
    // HALAMAN EDIT
    // =========================
    public function edit($id)
    {
        $modul = ModulFile::findOrFail($id);

        return view('edit_modul', compact('modul'));
    }

    // =========================
    // UPDATE DATA
    // =========================
    public function update(Request $request, $id)
    {
        $modul = ModulFile::findOrFail($id);

        $modul->update([
            'nama_modul' => $request->nama_modul
        ]);

        return redirect('/modul-saya')
            ->with('success', 'Modul berhasil diperbarui');
    }

    // =========================
    // HAPUS
    // =========================
    public function destroy($id)
    {
        $modul = ModulFile::findOrFail($id);

        // hapus file
        $path = public_path('uploads/' . $modul->file);

        if (file_exists($path)) {
            unlink($path);
        }

        $modul->delete();

        return redirect('/modul-saya')
            ->with('success', 'Modul berhasil dihapus');
    }
}