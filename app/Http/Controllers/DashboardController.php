<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rpp;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // total modul user login
        $totalModul = Rpp::where('user_id', $userId)->count();

        // sudah dievaluasi
        $sudahDievaluasi = Rpp::where('user_id', $userId)
            ->where('status', 'dievaluasi')
            ->count();

        // menunggu pengawas
        $menungguPengawas = Rpp::where('user_id', $userId)
            ->where('status', 'menunggu')
            ->count();

        return view('dashboard', compact(
            'totalModul',
            'sudahDievaluasi',
            'menungguPengawas'
        ));
    }
}