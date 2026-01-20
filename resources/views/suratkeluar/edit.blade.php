@extends('layouts.home')
@section('title_page', 'Edit Surat Keluar')
@section('content')

    <form action="{{ route('suratkeluar.update', $suratKeluar->id) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="container">
            <!-- No Surat -->
            <div class="form-group">
                <label for="nomor_surat">Nomor Surat</label>
                <input type="text" name="nomor_surat" id="nomor_surat" class="form-control @error('nomor_surat') is-invalid @enderror" value="{{ old('nomor_surat', $suratKeluar->nomor_surat) }}">
                @error('nomor_surat')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>


            <!-- Tanggal Surat -->
            <div class="form-group">
                <label for="tanggal_surat">Tanggal Surat</label>
                <input type="date" name="tanggal_surat" id="tanggal_surat" class="form-control @error('tanggal_surat') is-invalid @enderror" value="{{ old('tanggal_surat', $suratKeluar->tanggal_surat) }}">
                @error('tanggal_surat')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <!-- Nomor Surat -->

            <!-- Tanggal Surat Keluar -->
            <div class="form-group">
                <label for="tanggal_surat_keluar">Tanggal Surat Keluar</label>
                <input type="date" name="tanggal_surat_keluar" id="tanggal_surat_keluar" class="form-control @error('tanggal_surat_keluar') is-invalid @enderror" value="{{ old('tanggal_surat_keluar', $suratKeluar->tanggal_surat_keluar) }}">
                @error('tanggal_surat_keluar')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <!-- Tujuan -->
            <div class="form-group">
                <label for="tujuan">Tujuan</label>
                <input type="text" name="tujuan" id="tujuan" class="form-control @error('tujuan') is-invalid @enderror" value="{{ old('tujuan', $suratKeluar->tujuan) }}">
                @error('tujuan')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <!-- Perihal -->
            <div class="form-group">
                <label for="perihal">Perihal</label>
                <input type="text" name="perihal" id="perihal" class="form-control @error('perihal') is-invalid @enderror" value="{{ old('perihal', $suratKeluar->perihal) }}">
                @error('perihal')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <!-- Upload Surat (Opsional, jika ingin mengganti file) -->
            <div class="form-group">
                <label for="file_surat">Upload Surat (Opsional)</label>
                <input type="file" name="file_surat" id="file_surat" class="form-control @error('file_surat') is-invalid @enderror">
                @error('file_surat')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror

                <!-- Menampilkan file lama jika ada -->
                @if($suratKeluar->file_surat)
                    <div class="mt-2">
                        <label>File Surat Lama:</label>
                        <a href="{{ asset('storage/' . $suratKeluar->file_surat) }}" target="_blank" class="btn btn-info btn-sm">Lihat File</a>
                    </div>
                @endif
            </div>

            <!-- Tombol Submit -->
            <div class="form-group mt-3">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('suratkeluar.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </form>

@endsection
