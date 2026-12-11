<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\BarangTemuan;
use App\Services\ImageBlurService;

class BarangTemuanUserController extends Controller
{
    // Membuat foto blur
    private function generateBlur($foto)
    {
        $source = Storage::disk('public')->path($foto);

        $namaFile = basename($foto);

        $destination = Storage::disk('public')->path(
            'blurred/barang_temuan/' . $namaFile
        );

        $blurService = new ImageBlurService();
        $blurService->blur($source, $destination);
    }

    // Menghapus foto blur
    private function deleteBlur($foto)
    {
        $namaFile = basename($foto);

        Storage::disk('public')->delete(
            'blurred/barang_temuan/' . $namaFile
        );
    }

    // Menampilkan laporan barang temuan milik user
    public function index()
    {
        $barangTemuan = BarangTemuan::where('id_user', session('id_user'))
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.barang_temuan.index', compact('barangTemuan'));
    }

    // Menampilkan form tambah barang temuan
    public function create()
    {
        return view('user.barang_temuan.create');
    }

    // Menyimpan laporan barang temuan
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'tanggal_temuan' => 'required|date',
            'lokasi_temuan' => 'required|string|max:255',
        ]);

        $foto = $request->file('foto')->store('barang_temuan', 'public');

        BarangTemuan::create([
            'id_user' => session('id_user'),
            'nama_barang' => $request->nama_barang,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'foto' => $foto,
            'tanggal_temuan' => $request->tanggal_temuan,
            'lokasi_temuan' => $request->lokasi_temuan,
            'status' => 'belum_diambil',
            'created_at' => now(),
        ]);

        if (in_array(strtolower($request->kategori), ['kartu', 'dokumen'])) {
            $this->generateBlur($foto);
        }

        return redirect()
            ->route('user.barang-temuan.index')
            ->with('success', 'Laporan barang temuan berhasil ditambahkan!');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $barang = BarangTemuan::where('id_temuan', $id)
            ->where('id_user', session('id_user'))
            ->firstOrFail();

        return view('user.barang_temuan.edit', compact('barang'));
    }

    // Memperbarui laporan
    public function update(Request $request, $id)
    {
        $barang = BarangTemuan::where('id_temuan', $id)
            ->where('id_user', session('id_user'))
            ->firstOrFail();

        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'tanggal_temuan' => 'required|date',
            'lokasi_temuan' => 'required|string|max:255',
        ]);

        $data = [
            'nama_barang' => $request->nama_barang,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'tanggal_temuan' => $request->tanggal_temuan,
            'lokasi_temuan' => $request->lokasi_temuan,
        ];

        if ($request->hasFile('foto')) {
            if ($barang->foto) {
                Storage::disk('public')->delete($barang->foto);
                $this->deleteBlur($barang->foto);
            }

            $data['foto'] = $request->file('foto')
                ->store('barang_temuan', 'public');
        }

        $barang->update($data);

        // Membuat blur jika kategori kartu atau dokumen
        if (in_array(strtolower($barang->kategori), ['kartu', 'dokumen'])) {
            $this->generateBlur($barang->foto);
        } else {
            $this->deleteBlur($barang->foto);
        }

        return redirect()
            ->route('user.barang-temuan.index')
            ->with('success', 'Laporan berhasil diperbarui!');
    }

    // Menghapus laporan
    public function destroy($id)
    {
        $barang = BarangTemuan::where('id_temuan', $id)
            ->where('id_user', session('id_user'))
            ->firstOrFail();

        if ($barang->foto) {
            Storage::disk('public')->delete($barang->foto);
            $this->deleteBlur($barang->foto);
        }

        $barang->delete();

        return redirect()
            ->route('user.barang-temuan.index')
            ->with('success', 'Laporan berhasil dihapus!');
    }

    // Mengubah status barang temuan
    public function updateStatus(Request $request, $id)
    {
        $barang = BarangTemuan::where('id_temuan', $id)
            ->where('id_user', session('id_user'))
            ->firstOrFail();

        $request->validate([
            'status' => 'required|in:belum_diambil,sudah_diambil',
        ]);

        $barang->update([
            'status' => $request->status,
        ]);

        return redirect()
            ->route('user.barang-temuan.index')
            ->with('success', 'Status barang temuan berhasil diperbarui!');
    }
}
