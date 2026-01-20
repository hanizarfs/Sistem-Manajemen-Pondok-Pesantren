@extends('layouts.home')
@section('title_page','Tambah Data Tahun Pelajaran')
@section('content')

    <form action="{{ route('tahun_pelajarans.store') }}" method="post">
        @csrf
        <div class="container">
            <!-- Field Tahun Pelajaran -->
            <div class="form-group">
                <label for="tahun">Tahun Pelajaran</label>
                <input type="text" name="tahun" id="tahun" class="form-control @error('tahun') is-invalid @enderror" value="{{ old('tahun') }}" placeholder="Contoh: 2025-2026">
                @error('tahun')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <div class="form-group">
                <label for="semester">Semester</label>
                <input type="text" name="semester" id="semester" class="form-control @error('semester') is-invalid @enderror" value="{{ old('semester') }}">
                @error('semester')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <!-- Tombol Submit dan Batal -->
            <div class="form-group mt-3">
                <button type="submit" class="btn btn-primary">Tambah</button>
                <a href="{{ route('tahun_pelajarans.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </form>

@endsection
