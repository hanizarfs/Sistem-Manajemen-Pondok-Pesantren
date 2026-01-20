@extends('layouts.home')
@section('title_page','Tambah Data Program')
@section('content')

    <form action="{{ route('program.store') }}" method="post">
        @csrf
        <div class="container">
            <!-- Field Nama Program -->
            <div class="form-group">
                <label for="nama_program">Nama Program</label>
                <input type="text" name="nama_program" id="nama_program" class="form-control @error('nama_program') is-invalid @enderror" value="{{ old('nama_program') }}">
                @error('nama_program')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <!-- Tombol Submit dan Batal -->
            <div class="form-group mt-3">
                <button type="submit" class="btn btn-primary">Tambah</button>
                <a href="{{ route('program.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </form>

@endsection
