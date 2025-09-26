<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Imports\SecondHandCarImport;
use App\Services\KaggleApiService;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\File; // <-- Tambahkan ini
use Throwable;

class ImportCarSalesCommand extends Command
{
    protected $signature = 'import:car-sales';
    protected $description = 'Download and import car sales data from Kaggle API';
    protected $kaggleApiService;

    public function __construct(KaggleApiService $kaggleApiService) {
        parent::__construct();
        $this->kaggleApiService = $kaggleApiService;
    }

    public function handle() {
        $this->info('🚀 Memulai proses impor data mobil...');
        try {
            $this->info('📥 Mengunduh dataset dari Kaggle...');
            $this->kaggleApiService->downloadAndExtractDataset();
            $this->info('👍 Dataset berhasil diunduh.');

            // --- BAGIAN YANG DIPERBAIKI ---
            // Secara dinamis mencari file .csv di dalam folder temp
            $tempPath = storage_path('app/kaggle_temp');
            $files = File::glob($tempPath . '/*.csv');

            if (empty($files)) {
                // Lemparkan error jika tidak ada file CSV yang ditemukan
                throw new \Exception('Tidak ada file .csv yang ditemukan di dalam folder unduhan.');
            }

            // Ambil path file CSV pertama yang ditemukan
            $csvPath = $files[0];
            $this->info('✔️ File ditemukan: ' . basename($csvPath));
            // --- AKHIR BAGIAN YANG DIPERBAIKI ---

            $this->info('⏳ Memproses dan memasukkan data ke database...');
            Excel::import(new SecondHandCarImport, $csvPath);
            $this->info('✅ Proses impor data mobil berhasil diselesaikan.');

        } catch (Throwable $e) {
            $this->error('❌ Terjadi error: ' . $e->getMessage());
        } finally {
            $this->info('🧹 Membersihkan file sementara...');
            $this->kaggleApiService->cleanup();
        }
    }
}