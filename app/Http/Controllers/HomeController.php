<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'EcoAgro Information System',
            'tagline' => 'Solusi Digital untuk Pertanian Berkelanjutan',
            'description' => 'Platform manajemen pertanian modern untuk memantau cuaca, mengatur jadwal panen, dan menganalisis kualitas tanah demi hasil panen yang optimal.',
            'features' => [
                'Pemantauan Cuaca Real-time',
                'Sistem Manajemen Panen',
                'Analisis Kualitas Tanah',
                'Konsultasi Pakar Pertanian'
            ]
        ];

        return view('home', $data);
    }
}