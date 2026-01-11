<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Testimonial; // Pastikan model diimport

class TestimonialController extends Controller
{
    public function index()
    {
        $name = "Syahlana Putra Group";
        // Ambil data terbaru dari database
        $testimonials = Testimonial::orderBy('created_at', 'desc')->get();
        
        return view('testimoni', compact('testimonials', 'name'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'rating' => 'required|integer',
            'pesan' => 'required'
        ]);

        Testimonial::create($request->all());

        return redirect()->back()->with('success', 'Ulasan berhasil dikirim!');
    }

    // TAMBAHKAN FUNGSI INI
    public function destroy($id)
    {
        $testimonial = Testimonial::findOrFail($id);
        $testimonial->delete();

        return redirect()->back()->with('success', 'Ulasan berhasil dihapus!');
    }
}