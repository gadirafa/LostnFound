<?php

namespace App\Http\Controllers;

use App\Models\BarangTemuan;

class BarangTemuanDetailController extends Controller
{
    public function detail($id)
    {
        $barang = BarangTemuan::with('user')->findOrFail($id);

        $kontak = $barang->user->kontak ?? '';

        $wa = preg_replace('/[^0-9]/', '', $kontak);

        if (substr($wa, 0, 1) == '0') {
            $wa = '62' . substr($wa, 1);
        }

        $linkWa = '';

        if (!empty($wa)) {
            $pesan = "Halo, saya melihat laporan barang temuan "
                . $barang->nama_barang
                . " di website Lost & Found. Apakah barang ini masih tersedia?";

            $linkWa = "https://wa.me/" . $wa . "?text=" . urlencode($pesan);
        }

        return view('public.detail_barang_temuan', compact(
            'barang',
            'linkWa'
        ));
    }
}
