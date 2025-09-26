<?php
namespace App\Imports;
use App\Models\SecondHandCar;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Illuminate\Support\Str;

class SecondHandCarImport implements ToModel, WithHeadingRow, WithBatchInserts, WithChunkReading
{
    public function model(array $row) {
        // --- BAGIAN YANG DIPERBAIKI ---
        // Ubah semua kunci (nama kolom) menjadi huruf kecil.
        // Ini membuat kode kebal terhadap perbedaan 'Brand', 'brand', atau 'BRAND'.
        $row = array_change_key_case($row, CASE_LOWER);
        // --- AKHIR BAGIAN YANG DIPERBAIKI ---

        // Sekarang, sisa kode akan berjalan dengan benar
        $price = $row['price'] ? (int) preg_replace('/[^\d]/', '', $row['price']) : 0;
        
        // Validasi data (sekarang menggunakan kunci huruf kecil)
        if ($price === 0 || empty($row['brand'])) {
            return null;
        }

        return new SecondHandCar([
            'brand'         => trim($row['brand']),
            'model'         => trim($row['model']),
            'year'          => (int) $row['year'],
            'mileage'       => (int) ($row['mileage'] ?? 0),
            'engine_volume' => (float) ($row['engine_volume'] ?? 0),
            'fuel_type'     => Str::lower(trim($row['fuel_type'])),
            'transmission'  => Str::lower(trim($row['transmission'])),
            'price'         => $price,
            'color'         => trim($row['color']),
        ]);
    }
    public function batchSize(): int { return 500; }
    public function chunkSize(): int { return 500; }
}
