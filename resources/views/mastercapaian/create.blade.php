@extends('layouts.home')
@section('title_page','Tambah Data Master Capaian')
@section('content')

    <form action="{{ route('mastercapaian.store') }}" method="post">
        @csrf
        <div class="container">
            <!-- Field Nama Capaian -->
            <div class="form-group">
                <label for="nama_capaian">Nama Capaian</label>
                <input type="text" name="nama_capaian" id="nama_capaian" class="form-control @error('nama_capaian') is-invalid @enderror" value="{{ old('nama_capaian') }}">
                @error('nama_capaian')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
            <!-- Tombol Submit dan Batal -->
            <div class="form-group mt-3">
                <button type="submit" class="btn btn-primary">Tambah</button>
                <a href="{{ route('mastercapaian.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </form>

@endsection
