<?php

namespace App\Imports;

use App\Models\Siswa;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SiswaImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // Cek apakah NISN sudah ada
        $existing = Siswa::where('nisn', $row['nisn'])->first();

        if ($existing) {
            // Update data jika sudah ada
            $existing->update([
                'nama_siswa' => $row['nama_siswa'],
                'kelas'      => $row['kelas'],
            ]);

            return null; // Tidak membuat record baru
        }

        // Jika belum ada, buat baru
        return new Siswa([
            'nisn'        => $row['nisn'],
            'nama_siswa'  => $row['nama_siswa'],
            'kelas'       => $row['kelas'],
        ]);
    }
}
