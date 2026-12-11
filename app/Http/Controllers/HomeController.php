<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BarangTemuan;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = BarangTemuan::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        $barangTemuan = $query->orderBy('created_at', 'desc')->get();

        foreach ($barangTemuan as $barang) {
         $barang->foto_blur = in_array($barang->kategori, [
        'kartu',
        'dokumen'
         ]);
}
        return view('public.home', compact('barangTemuan'));
    }
}
