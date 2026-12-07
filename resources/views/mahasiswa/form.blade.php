@extends('layouts.app')

@section('title', 'Form Input Nama & NIM - Session Laravel')
@section('heading', 'Input Data Mahasiswa')
@section('subheading', 'Isi Nama dan NIM di bawah ini untuk disimpan ke dalam Session Laravel.')

@section('content')
    @if (session('info'))
        <div class="alert alert-info">
            {{ session('info') }}
        </div>
    @endif

    @if ($mahasiswa)
        <div class="alert alert-info">
            Saat ini sudah ada data di session atas nama <strong>{{ $mahasiswa->nama }}</strong> ({{ $mahasiswa->nim }}). Kirim ulang form untuk memperbarui data.
        </div>
    @endif

    <form action="{{ route('mahasiswa.simpan') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input
                type="text"
                id="nama"
                name="nama"
                value="{{ old('nama', $mahasiswa->nama ?? '') }}"
                placeholder="Contoh: Rafael Ibrani Sinata"
                required
                autofocus
            >
            @error('nama')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="nim">NIM</label>
            <input
                type="text"
                id="nim"
                name="nim"
                value="{{ old('nim', $mahasiswa->nim ?? '') }}"
                placeholder="Contoh: 1301223001"
                required
            >
            @error('nim')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="actions">
            <button type="submit" class="btn btn-primary">Simpan ke Session</button>

            @if ($mahasiswa)
                <a href="{{ route('mahasiswa.tampil') }}" class="btn btn-secondary">Lihat Hasil Session</a>
            @endif
        </div>
    </form>
@endsection
