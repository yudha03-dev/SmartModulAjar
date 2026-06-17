<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class RedirectController extends Controller
{
    public function cek()
    {
        if (Auth::user()->role == 'pengawas') {

            return redirect('/dashboard-pengawas');

        }

        return redirect('/dashboard');
    }
}