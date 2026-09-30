<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    /**
     * Tampilkan landing page publik.
     */
    public function index()
    {
        return view('landing');
    }
}
