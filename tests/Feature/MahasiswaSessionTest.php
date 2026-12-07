<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MahasiswaSessionTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_form_dapat_diakses(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Input Data Mahasiswa');
        $response->assertSee('Nama Lengkap');
        $response->assertSee('NIM');
    }

    public function test_input_nama_dan_nim_tersimpan_ke_session_dan_tampil_di_halaman_kedua(): void
    {
        $submitResponse = $this->post('/simpan', [
            'nama' => 'Budi Santoso',
            'nim' => '1301223001',
        ]);

        $submitResponse->assertRedirect('/tampil');
        $submitResponse->assertSessionHas('data_mahasiswa', function (array $data): bool {
            return $data['nama'] === 'Budi Santoso' && $data['nim'] === '1301223001';
        });

        // Akses halaman kedua secara terpisah untuk memastikan data dibaca dari session
        $tampilResponse = $this->get('/tampil');
        $tampilResponse->assertStatus(200);
        $tampilResponse->assertSee('Budi Santoso');
        $tampilResponse->assertSee('1301223001');
        $tampilResponse->assertSee('Session Laravel');
    }

    public function test_validasi_menolak_input_kosong(): void
    {
        $response = $this->from('/')->post('/simpan', [
            'nama' => '',
            'nim' => '',
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHasErrors(['nama', 'nim']);
    }

    public function test_halaman_tampil_menampilkan_pesan_jika_session_kosong(): void
    {
        $response = $this->get('/tampil');

        $response->assertStatus(200);
        $response->assertSee('Belum ada data Nama dan NIM yang tersimpan di dalam session.');
    }

    public function test_hapus_session_menghapus_data_mahasiswa(): void
    {
        $this->post('/simpan', [
            'nama' => 'Siti Aminah',
            'nim' => '1301223099',
        ]);

        $hapusResponse = $this->post('/hapus-session');
        $hapusResponse->assertRedirect('/');
        $hapusResponse->assertSessionMissing('data_mahasiswa');

        $tampilResponse = $this->get('/tampil');
        $tampilResponse->assertSee('Belum ada data Nama dan NIM yang tersimpan di dalam session.');
    }

    public function test_output_blade_aman_terhadap_xss(): void
    {
        $this->post('/simpan', [
            'nama' => '<script>alert("xss")</script>',
            'nim' => '1301223002',
        ]);

        $tampilResponse = $this->get('/tampil');
        $tampilResponse->assertStatus(200);
        $tampilResponse->assertDontSee('<script>alert("xss")</script>', false);
        $tampilResponse->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false);
    }
}
