<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Absen;
use App\Models\Siswa;
use App\Models\Riwayat;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Dashboard Admin
    public function index()
    {
        $totalSiswa = Siswa::count();
        $totalAbsen = Absen::count();

        // Hitung absen hari ini
        $absenHariIni = Absen::whereDate('created_at', Carbon::today())->count();

        return view('admin.dashboard', compact(
            'totalSiswa',
            'totalAbsen',
            'absenHariIni'
        ));
    }

    // History Absen
    public function history(Request $request)
    {
        $query = Riwayat::query();

        // Filter nama
        if ($request->search) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        // Filter tanggal berdasarkan created_at
        if ($request->tanggal) {
            $query->whereDate('created_at', $request->tanggal);
        }

        // Sorting terbaru
        $absen = $query->orderBy('created_at', 'DESC')->paginate(50);

        return view('admin.riwayat', compact('absen'));
    }
}
