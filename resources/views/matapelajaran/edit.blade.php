@extends('layouts.home')
@section('title_page', 'Edit Data Mata Pelajaran')
@section('content')

    <form action="{{ route('matapelajaran.update', $mataPelajaran->id) }}" method="post">
        @csrf
        @method('PUT')
        <div class="container">
            <!-- Field Nama Mata Pelajaran -->
            <div class="form-group">
                <label for="nama">Nama Mata Pelajaran</label>
                <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $mataPelajaran->nama) }}">
                @error('nama')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <!-- Tombol Submit dan Batal -->
            <div class="form-group mt-3">
                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="{{ route('matapelajaran.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </form>

@endsection
