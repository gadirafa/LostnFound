<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BarangHilang;

class BarangHilangController extends Controller
{
    public function index(Request $request)
    {
        $query = BarangHilang::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        $barangHilang = $query->orderBy('created_at', 'desc')->get();

        return view('public.barang_hilang', compact('barangHilang'));
    }
}
