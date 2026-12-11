<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\BarangHilang;
use App\Models\BarangTemuan;
use App\Services\ImageBlurService;
use Illuminate\Support\Facades\Storage;

class GenerateBlurredImages extends Command
{
    protected $signature = 'images:generate-blur';

    protected $description = 'Generate foto blur untuk kategori Kartu dan Dokumen';

    public function handle(ImageBlurService $blurService)
    {
        $data = [
            [
                'model' => BarangHilang::class,
                'folder' => 'barang_hilang'
            ],
            [
                'model' => BarangTemuan::class,
                'folder' => 'barang_temuan'
            ]
        ];

        foreach ($data as $item) {

            $barangList = $item['model']::whereIn(
                'kategori',
                ['kartu', 'dokumen']
            )->get();

            foreach ($barangList as $barang) {

                if (!$barang->foto) {
                    continue;
                }

                $source = Storage::disk('public')->path($barang->foto);

                $namaFile = basename($barang->foto);

                $destination = Storage::disk('public')->path(
                    'blurred/' . $item['folder'] . '/' . $namaFile
                );

                if (!file_exists($source)) {
                    $this->warn('Foto tidak ditemukan: ' . $barang->foto);
                    continue;
                }

                if ($blurService->blur($source, $destination)) {
                    $this->info('Berhasil blur: ' . $barang->nama_barang);
                } else {
                    $this->error('Gagal blur: ' . $barang->nama_barang);
                }
            }
        }

        $this->info('Proses generate foto blur selesai!');

        return Command::SUCCESS;
    }
}
