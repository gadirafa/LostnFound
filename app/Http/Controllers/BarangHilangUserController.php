<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\BarangHilang;
use App\Services\ImageBlurService;

class BarangHilangUserController extends Controller
{
    // Membuat foto blur jika kategori kartu atau dokumen
    private function generateBlur($foto)
    {
        if (!$foto) {
            return;
        }

        $blurService = app(ImageBlurService::class);

        $source = Storage::disk('public')->path($foto);

        $namaFile = basename($foto);

        $destination = Storage::disk('public')->path(
            'blurred/barang_hilang/' . $namaFile
        );

        $blurService->blur($source, $destination);
    }

    // Menghapus foto blur
    private function deleteBlur($foto)
    {
        if (!$foto) {
            return;
        }

        $namaFile = basename($foto);

        Storage::disk('public')->delete(
            'blurred/barang_hilang/' . $namaFile
        );
    }

    // Menampilkan laporan barang hilang milik user
    public function index()
    {
        $barangHilang = BarangHilang::where('id_user', session('id_user'))
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.barang_hilang.index', compact('barangHilang'));
    }

    // Menampilkan form tambah barang hilang
    public function create()
    {
        return view('user.barang_hilang.create');
    }

    // Menyimpan laporan barang hilang
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'tanggal_hilang' => 'required|date',
            'lokasi_hilang' => 'required|string|max:255',
        ]);

        $foto = $request->file('foto')->store('barang_hilang', 'public');

        $barang = BarangHilang::create([
            'id_user' => session('id_user'),
            'nama_barang' => $request->nama_barang,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'foto' => $foto,
            'tanggal_hilang' => $request->tanggal_hilang,
            'lokasi_hilang' => $request->lokasi_hilang,
            'status' => 'hilang',
            'created_at' => now(),
        ]);

        if (in_array(strtolower($barang->kategori), ['kartu', 'dokumen'])) {
            $this->generateBlur($foto);
        }

        return redirect()
            ->route('user.barang-hilang.index')
            ->with('success', 'Laporan barang hilang berhasil ditambahkan!');
    }

    // Menampilkan form edit barang hilang
    public function edit($id)
    {
        $barang = BarangHilang::where('id_hilang', $id)
            ->where('id_user', session('id_user'))
            ->firstOrFail();

        return view('user.barang_hilang.edit', compact('barang'));
    }

    // Memperbarui laporan barang hilang
    public function update(Request $request, $id)
    {
        $barang = BarangHilang::where('id_hilang', $id)
            ->where('id_user', session('id_user'))
            ->firstOrFail();

        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'tanggal_hilang' => 'required|date',
            'lokasi_hilang' => 'required|string|max:255',
        ]);

        $kategoriBaru = strtolower($request->kategori);

        $data = [
            'nama_barang' => $request->nama_barang,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'tanggal_hilang' => $request->tanggal_hilang,
            'lokasi_hilang' => $request->lokasi_hilang,
        ];

        $fotoLama = $barang->foto;

        if ($request->hasFile('foto')) {
            if ($fotoLama) {
                Storage::disk('public')->delete($fotoLama);
                $this->deleteBlur($fotoLama);
            }

            $fotoBaru = $request->file('foto')
                ->store('barang_hilang', 'public');

            $data['foto'] = $fotoBaru;
        } else {
            $fotoBaru = $fotoLama;
        }

        $barang->update($data);

        if (in_array($kategoriBaru, ['kartu', 'dokumen'])) {
            $this->generateBlur($fotoBaru);
        } else {
            $this->deleteBlur($fotoBaru);
        }

        return redirect()
            ->route('user.barang-hilang.index')
            ->with('success', 'Laporan berhasil diperbarui!');
    }

    // Menghapus laporan barang hilang
    public function destroy($id)
    {
        $barang = BarangHilang::where('id_hilang', $id)
            ->where('id_user', session('id_user'))
            ->firstOrFail();

        if ($barang->foto) {
            Storage::disk('public')->delete($barang->foto);
            $this->deleteBlur($barang->foto);
        }

        $barang->delete();

        return redirect()
            ->route('user.barang-hilang.index')
            ->with('success', 'Laporan berhasil dihapus!');
    }

    // Mengubah status barang hilang
    public function updateStatus(Request $request, $id)
    {
        $barang = BarangHilang::where('id_hilang', $id)
            ->where('id_user', session('id_user'))
            ->firstOrFail();

        $request->validate([
            'status' => 'required|in:hilang,ditemukan,selesai',
        ]);

        $barang->update([
            'status' => $request->status,
        ]);

        return redirect()
            ->route('user.barang-hilang.index')
            ->with('success', 'Status barang berhasil diperbarui!');
    }
}
