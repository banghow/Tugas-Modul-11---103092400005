<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller untuk menangani alur form input dan tampilan data mahasiswa berbasis Session.
 */
class MahasiswaController extends Controller
{
    /**
     * Halaman 1: Menampilkan form input Nama dan NIM.
     */
    public function index(): View
    {
        $mahasiswa = Mahasiswa::dariSession();

        return view('mahasiswa.form', [
            'mahasiswa' => $mahasiswa,
        ]);
    }

    /**
     * Memvalidasi input form lalu menyimpan Nama dan NIM ke dalam Session Laravel.
     */
    public function simpan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'min:2', 'max:100'],
            'nim' => ['required', 'string', 'min:3', 'max:30'],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'nama.min' => 'Nama minimal 2 karakter.',
            'nama.max' => 'Nama maksimal 100 karakter.',
            'nim.required' => 'NIM wajib diisi.',
            'nim.min' => 'NIM minimal 3 karakter.',
            'nim.max' => 'NIM maksimal 30 karakter.',
        ]);

        Mahasiswa::simpanKeSession($validated['nama'], $validated['nim']);

        return redirect()
            ->route('mahasiswa.tampil')
            ->with('sukses', 'Data Nama dan NIM berhasil disimpan ke dalam Session!');
    }

    /**
     * Halaman 2: Menampilkan data Nama dan NIM yang diambil dari Session Laravel.
     */
    public function tampil(): View
    {
        $mahasiswa = Mahasiswa::dariSession();

        return view('mahasiswa.tampil', [
            'mahasiswa' => $mahasiswa,
        ]);
    }

    /**
     * Menghapus data mahasiswa yang tersimpan di Session Laravel.
     */
    public function hapus(): RedirectResponse
    {
        Mahasiswa::hapusSession();

        return redirect()
            ->route('mahasiswa.form')
            ->with('info', 'Data di Session berhasil dihapus.');
    }
}
