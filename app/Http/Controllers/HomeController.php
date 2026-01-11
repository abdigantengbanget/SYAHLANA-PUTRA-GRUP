<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $data = [
            'name' => 'Syahlana Putra Group',
            'tagline' => 'Cita Rasa Asli Petis Udang Jawa Timur',
            'description' => 'Syahlana Putra Group merupakan usaha mikro, kecil, dan menengah (UMKM) yang berdiri sejak tahun 2017 di Desa Sukorejo, Kecamatan Sedayu, Kabupaten Gresik, Jawa Timur.',
            'history' => 'Awalnya mula usaha ini bergerak di bidang penjualan kavling, namun seiring berjalannya waktu, pemilik melihat peluang baru di sektor kuliner khas daerah. Berbekal koneksi dan pengalaman dalam berbisnis, Syahlana Putra Group kemudian beralih fokus pada produksi dan penjualan petis udang.',
            'achievement' => 'Pergantian bidang usaha menunjukkan hasil yang positif, terbukti dengan keberhasilan menarik perhatian masyarakat dan telah dikenal luas hingga ke berbagai daerah di sekitar Jawa Timur. Sebagai pelaku UMKM, Syahlana Putra Group terus menjaga kualitas bahan baku, mempertahankan cita rasa, dan memastikan konsistensi produknya.'
        ];

        return view('home', $data);
    }
}