@extends('layouts.home')

@section('title_page', 'Tambah Data Profil')

@section('content')

    <form action="{{ route('profil.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="container">
            <!-- Nama Lembaga -->
            <div class="form-group">
                <label for="nama_lembaga">Nama Lembaga</label>
                <input type="text" name="nama_lembaga" id="nama_lembaga" class="form-control @error('nama_lembaga') is-invalid @enderror" value="{{ old('nama_lembaga') }}">
                @error('nama_lembaga')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <!-- Alamat -->
            <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea name="alamat" id="alamat" class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat') }}</textarea>
                @error('alamat')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <!-- Logo (File Upload) -->
            <div class="form-group">
                <label for="logo">Logo</label>
                <input type="file" name="logo" id="logo" class="form-control @error('logo') is-invalid @enderror">
                @error('logo')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <!-- Nama Pimpinan -->
            <div class="form-group">
                <label for="nama_pimpinan">Nama Pimpinan</label>
                <input type="text" name="nama_pimpinan" id="nama_pimpinan" class="form-control @error('nama_pimpinan') is-invalid @enderror" value="{{ old('nama_pimpinan') }}">
                @error('nama_pimpinan')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <!-- Nama Kepala Pengurus -->
            <div class="form-group">
                <label for="nama_kepala_pengurus">Nama Kepala Pengurus</label>
                <input type="text" name="nama_kepala_pengurus" id="nama_kepala_pengurus" class="form-control @error('nama_kepala_pengurus') is-invalid @enderror" value="{{ old('nama_kepala_pengurus') }}">
                @error('nama_kepala_pengurus')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <!-- Tombol Submit dan Batal -->
            <div class="form-group mt-3">
                <button type="submit" class="btn btn-primary">Tambah Profil</button>
                <a href="{{ route('profil.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </form>

@endsection
