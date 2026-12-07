<?php

namespace App\Models;

/**
 * Model Mahasiswa untuk membungkus dan mengelola data Nama & NIM pada Session Laravel.
 */
class Mahasiswa
{
    private const SESSION_KEY = 'data_mahasiswa';

    public function __construct(
        public readonly string $nama,
        public readonly string $nim,
        public readonly ?string $waktuDisimpan = null,
    ) {}

    /**
     * Menyimpan data nama dan NIM mahasiswa ke dalam session Laravel.
     */
    public static function simpanKeSession(string $nama, string $nim): self
    {
        $waktu = now()->format('d M Y, H:i:s');

        session()->put(self::SESSION_KEY, [
            'nama' => $nama,
            'nim' => $nim,
            'waktu_disimpan' => $waktu,
        ]);

        return new self($nama, $nim, $waktu);
    }

    /**
     * Mengambil data mahasiswa dari session Laravel jika tersedia.
     */
    public static function dariSession(): ?self
    {
        $data = session()->get(self::SESSION_KEY);

        if (! is_array($data) || empty($data['nama']) || empty($data['nim'])) {
            return null;
        }

        return new self(
            nama: (string) $data['nama'],
            nim: (string) $data['nim'],
            waktuDisimpan: isset($data['waktu_disimpan']) ? (string) $data['waktu_disimpan'] : null,
        );
    }

    /**
     * Menghapus data mahasiswa dari session Laravel.
     */
    public static function hapusSession(): void
    {
        session()->forget(self::SESSION_KEY);
    }
}
