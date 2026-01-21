<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use App\Models\Alternative;

class AlternativeSeeder extends Seeder
{
    public function run()
    {
        $path = database_path('data/data_bersih.json');

        if (!file_exists($path)) {
            $this->command->error('File JSON tidak ditemukan!');
            return;
        }

        $data = json_decode(file_get_contents($path), true);

        foreach ($data as $item) {
            Alternative::create([
                'nama_peneliti' => $item['Nama'] ?? '-',
                'judul'         => $item['Judul'] ?? '-',
                'bidang'        => $item['Status'] ?? '-',
                'tahun'         => $item['Tahun'] ?? now()->year,
            ]);
        }
    }
}