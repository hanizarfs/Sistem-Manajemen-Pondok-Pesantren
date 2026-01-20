@extends('layouts.home')
@section('title_page', 'Tambah Surat Masuk')
@section('content')

    <form action="{{ route('suratmasuk.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="container">
            <!-- No Surat -->
            <div class="form-group">
                <label for="nomor_surat">No Surat</label>
                <input type="text" name="nomor_surat" id="nomor_surat" class="form-control @error('nomor_surat') is-invalid @enderror" value="{{ old('nomor_surat') }}">
                @error('nomor_surat')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <!-- Tanggal Surat -->
            <div class="form-group">
                <label for="tanggal_surat">Tanggal Surat</label>
                <input type="date" name="tanggal_surat" id="tanggal_surat" class="form-control @error('tanggal_surat') is-invalid @enderror" value="{{ old('tanggal_surat') }}">
                @error('tanggal_surat')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group">
                <label for="tanggal_masuk">Tanggal Masuk</label>
                <input type="date" name="tanggal_masuk" id="tanggal_masuk" class="form-control @error('tanggal_masuk') is-invalid @enderror" value="{{ old('tanggal_masuk') }}">
                @error('tanggal_masuk')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <!-- Pengirim -->
            <div class="form-group">
                <label for="pengirim">Pengirim</label>
                <input type="text" name="pengirim" id="pengirim" class="form-control @error('pengirim') is-invalid @enderror" value="{{ old('pengirim') }}">
                @error('pengirim')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <!-- Perihal -->
            <div class="form-group">
                <label for="perihal">Perihal</label>
                <input type="text" name="perihal" id="perihal" class="form-control @error('perihal') is-invalid @enderror" value="{{ old('perihal') }}">
                @error('perihal')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <!-- Upload Surat -->
            <div class="form-group">
                <label for="file_surat">Upload Surat</label>
                <input type="file" name="file_surat" id="file_surat" class="form-control @error('file_surat') is-invalid @enderror">
                @error('file_surat')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <!-- Tombol Submit dan Batal -->
            <div class="form-group mt-3">
                <button type="submit" class="btn btn-primary">Tambah Surat Masuk</button>
                <a href="{{ route('suratmasuk.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </form>

@endsection
