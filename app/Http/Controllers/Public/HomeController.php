<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ProfilDesa;

class HomeController extends Controller
{
    public function index()
    {
        $profil = ProfilDesa::first();

        return view('welcome', compact('profil'));
    }
}
