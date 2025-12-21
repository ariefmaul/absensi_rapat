<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Absen;
use Illuminate\Http\Request;

class ScanController extends Controller
{
    public function scan(Request $request)
    {
        $request->validate([
            'qr_data' => 'required'
        ]);

        // QR berupa string JSON, contoh: ["12345","XII-RPL"]
        $decoded = json_decode($request->qr_data, true);

        if (!$decoded) {
            return response()->json(['message' => 'QR tidak valid'], 400);
        }

        $nisn = null;

        // Jika QR berupa ARRAY
        if (isset($decoded[0])) {
            $nisn = $decoded[0];
        }
        // Jika QR berupa OBJECT seperti {"nis_siswa": "..."}
        else if (isset($decoded['nis_siswa'])) {
            $nisn = $decoded['nis_siswa'];
        }

        if (!$nisn) {
            return response()->json(['message' => 'NISN tidak ditemukan dalam QR'], 400);
        }

        // Cari siswa
        $siswa = Siswa::where('nisn', $nisn)->first();

        if (!$siswa) {
            return response()->json(['message' => 'Siswa tidak ditemukan'], 404);
        }

        // Cek apakah sudah absen hari ini
        $today = now()->toDateString(); // format YYYY-MM-DD
        $existingAbsen = Absen::where('nisn', $nisn)
            ->whereDate('created_at', $today)
            ->first();

        if ($existingAbsen) {
            return response()->json([
                'message' => 'Siswa Sudah Melakukan Absen',
                'siswa' => $siswa
            ], 400);
        }

        // Simpan absen
        Absen::create([
            'nisn' => $nisn
        ]);

        return response()->json([
            'message' => 'Absensi berhasil',
            'siswa' => $siswa
        ]);
    }


    public function history()
    {
        $history = Absen::with(['siswa' => function ($q) {
            $q->select('nisn', 'nama_siswa', 'kelas');
        }])->latest()->get();

        return view('history', compact('history'));
    }
    public function pageHistory()
    {
        $history = Absen::with('siswa')->get();
        return view('history', compact('history'));
    }
}