<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ModulFile;


class PengawasController extends Controller
{
    // halaman upload guru
    public function upload()
    {
        return view('upload_modul');
    }

    // simpan file
    public function store(Request $request)
    {
        $request->validate([
            'nama_modul' => 'required',
            'file' => 'required|mimes:pdf,doc,docx'
        ]);

        $file = $request->file('file');

        $namaFile = time() . '.' . $file->extension();

        $file->move(public_path('uploads'), $namaFile);

        ModulFile::create([
            'user_id' => auth()->id(),
            'nama_modul' => $request->nama_modul,
            'file' => $namaFile,
            'status' => 'menunggu'
        ]);

        return redirect('/dashboard')
            ->with('success', 'File berhasil dikirim ke pengawas');
    }

    // halaman pengawas
public function index()
{
    if(auth()->user()->role != 'pengawas'){
        abort(403);
    }
$data = ModulFile::with('user')->latest()->get();
    return view('pengawas', compact('data'));

    }
public function updateStatus(Request $request, $id)
{
    $modul = ModulFile::findOrFail($id);

    $modul->update([
        'status' => $request->status,
        'komentar' => $request->komentar
    ]);

    return redirect()->back()
        ->with('success', 'Status berhasil diperbarui');
}
}

