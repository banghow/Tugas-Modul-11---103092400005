@extends('layouts.app')

@section('title', 'Tampilan Data Session - Laravel')
@section('heading', 'Data Mahasiswa (Session)')
@section('subheading', 'Halaman ini menampilkan Nama dan NIM yang diambil langsung dari Session Laravel.')

@section('content')
    @if (session('sukses'))
        <div class="alert alert-success">
            {{ session('sukses') }}
        </div>
    @endif

    @if ($mahasiswa)
        <div class="data-box">
            <div class="data-row">
                <span class="data-label">Nama Lengkap</span>
                <span class="data-value">{{ $mahasiswa->nama }}</span>
            </div>
            <div class="data-row">
                <span class="data-label">NIM</span>
                <span class="data-value">{{ $mahasiswa->nim }}</span>
            </div>
            @if ($mahasiswa->waktuDisimpan)
                <div class="data-row">
                    <span class="data-label">Waktu Disimpan</span>
                    <span class="data-value">{{ $mahasiswa->waktuDisimpan }}</span>
                </div>
            @endif
            <div class="data-row">
                <span class="data-label">Sumber Data</span>
                <span class="data-value">Session Laravel</span>
            </div>
        </div>

        <div class="actions">
            <a href="{{ route('mahasiswa.form') }}" class="btn btn-primary">Ubah / Input Ulang</a>

            <form action="{{ route('mahasiswa.hapus') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger">Hapus Session</button>
            </form>
        </div>
    @else
        <div class="alert alert-warn">
            Belum ada data Nama dan NIM yang tersimpan di dalam session.
        </div>

        <div class="empty-state">
            <p>Silakan isi form pada halaman pertama terlebih dahulu agar data tersimpan ke session.</p>
            <a href="{{ route('mahasiswa.form') }}" class="btn btn-primary">Kembali ke Halaman Form</a>
        </div>
    @endif
@endsection
