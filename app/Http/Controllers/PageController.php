<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    /**
     * Tampilkan halaman utama (home).
     */
    public function home()
    {
        return view('home');
    }

    /**
     * Tampilkan halaman tentang kami.
     */
    public function about()
    {
        return view('pages.about');
    }

    /**
     * Tampilkan halaman kontak.
     */
    public function contact()
    {
        return view('pages.contact');
    }
}
