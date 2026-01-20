@extends('layouts.home')
@section('title_page','Edit Data Kamar')
@section('content')

    <form action="{{ route('kamar.update', $kamar->id) }}" method="post">
        @csrf
        @method('PATCH')
        <div class="container">
            <!-- Field Nama Kamar -->
            <div class="form-group">
                <label for="nama_kamar">Nama Kamar</label>
                <input type="text" name="nama_kamar" id="nama_kamar" class="form-control @error('nama_kamar') is-invalid @enderror" value="{{ old('nama_kamar', $kamar->nama_kamar) }}">
                @error('nama_kamar')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <!-- Field Wali Kamar -->
            <div class="form-group">
                <label for="wali_kamar">Wali Kamar</label>
                <input type="text" name="wali_kamar" id="wali_kamar" class="form-control @error('wali_kamar') is-invalid @enderror" value="{{ old('wali_kamar', $kamar->wali_kamar) }}">
                @error('wali_kamar')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <!-- Tombol Submit dan Batal -->
            <div class="form-group mt-3">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('kamar.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </form>

@endsection
