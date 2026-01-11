<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        // Nama perusahaan untuk navbar & footer
        $name = "Syahlana Putra Group";

        // Data Produk - Sekarang ditambahkan key 'price' agar tidak eror
        $products = [
            [
                'id' => 1,
                'name' => 'Petis Cap Udang Mawar',
                'image' => 'mawar.jpg', 
                'price' => 70000, // Harga default awal
                'desc' => 'Petis udang legendaris dengan aroma khas yang kuat dan gurih. Simpan di tempat sejuk agar awet hingga 5 minggu.'
            ],
            [
                'id' => 2,
                'name' => 'Petis Cap Tiga Bawang',
                'image' => 'bawang.jpg', 
                'price' => 70000, // Harga default awal
                'desc' => 'Petis udang spesial dengan racikan bawang pilihan. Rasa lebih mantap untuk cocolan gorengan.'
            ],
            [
                'id' => 3,
                'name' => 'Petis Cap Tiga Tomat',
                'image' => 'tomat.jpg', 
                'price' => 70000, // Harga default awal
                'desc' => 'Petis udang manis dengan sentuhan tomat segar. Tekstur lebih lembut dan rasa lebih light.'
            ]
        ];

        return view('product', [
            'name' => $name,
            'title' => 'Produk Kami',
            'products' => $products
        ]);
    }

    public function show($id)
    {
        return "Halaman Detail Produk ID: " . $id;
    }
}