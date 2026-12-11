<?php

namespace App\Http\Controllers;

use App\Models\BarangHilang;

class BarangHilangDetailController extends Controller
{
    public function detail($id)
    {
        $barang = BarangHilang::with('user')->findOrFail($id);

        $kontak = $barang->user->kontak ?? '';

        $wa = preg_replace('/[^0-9]/', '', $kontak);

        if (substr($wa, 0, 1) == '0') {
            $wa = '62' . substr($wa, 1);
        }

        $linkWa = '';

        if (!empty($wa)) {
            $pesan = "Halo, saya melihat laporan barang hilang "
                . $barang->nama_barang
                . " di website Lost & Found. Mungkin barang Anda saya temukan.";

            $linkWa = "https://wa.me/" . $wa . "?text=" . urlencode($pesan);
        }

        return view('public.detail_barang_hilang', compact(
            'barang',
            'linkWa'
        ));
    }
}
