<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AboutController extends Controller
{
    public function index()
    {
        $theme = session('theme', 'light');
        $lang = session('lang', 'id');

        $profile = [
            'name' => 'Evaldo Raynardi',
            'age' => 20,
            'religion' => 'Buddha',
            'phone' => '0852-8406-3129',
            'email' => 'evaldoraynardi@gmail.com',
            'education' => 'Binus University, Master of Information Technology - Semester 5',
            'hobby' => 'Bermain game & Nonton film',
            'food' => 'Masakan Daging (Ayam, sapi, ikan)',
        ];

        return view('about', compact('theme', 'lang', 'profile'));
    }

    public function toggleTheme()
    {
        $theme = session('theme', 'light');
        session(['theme' => $theme === 'light' ? 'dark' : 'light']);
        return redirect()->back();
    }

    public function setLanguage($lang)
    {
        session(['lang' => $lang]);
        return redirect()->back();
    }

    public function download()
    {
        $profile = [
            'name' => 'Evaldo Raynardi',
            'age' => 20,
            'religion' => 'Buddha',
            'phone' => '0852-8406-3129',
            'email' => 'evaldoraynardi@gmail.com',
            'education' => 'Binus University, Master of Information Technology - Semester 5',
            'hobby' => 'Bermain game & Nonton film',
            'food' => 'Masakan Daging (Ayam, sapi, ikan)',
        ];

        $pdf = Pdf::loadView('about', [
            'theme' => session('theme', 'light'),
            'lang' => session('lang', 'id'),
            'profile' => $profile, // ✅ kirim datanya ke view
        ])->setPaper('a4', 'portrait');

        return $pdf->download('AboutMe.pdf');
    }
}

