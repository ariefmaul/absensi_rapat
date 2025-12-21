<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\SiswaImport;
use App\Exports\SiswaExport;

class SiswaController extends Controller
{
    // ============================
    // LIST DATA
    // ============================
    public function index()
    {
        $siswa = Siswa::orderBy('nama_siswa')->paginate(30);
        return view('admin.siswa.index', compact('siswa'));
    }

    // ============================
    // FORM TAMBAH
    // ============================
    public function create()
    {
        return view('admin.siswa.create');
    }

    // ============================
    // SIMPAN DATA
    // ============================
    public function store(Request $request)
    {
        $request->validate([
            'nisn' => 'required|unique:table_siswa,nisn',
            'nama_siswa' => 'required',
            'kelas' => 'required',
        ]);

        Siswa::create($request->all());

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil ditambahkan.');
    }

    // ============================
    // FORM EDIT
    // ============================
    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        return view('admin.siswa.edit', compact('siswa'));
    }

    // ============================
    // UPDATE
    // ============================
    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'nisn' => "required|unique:table_siswa,nisn,$id",
            'nama_siswa' => 'required',
            'kelas' => 'required',
        ]);

        $siswa->update($request->all());

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    // ============================
    // HAPUS
    // ============================
    public function destroy($id)
    {
        Siswa::destroy($id);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus.');
    }

    // ============================
    // IMPORT EXCEL
    // ============================
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(new SiswaImport, $request->file('file'));

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diimport.');
    }
}
