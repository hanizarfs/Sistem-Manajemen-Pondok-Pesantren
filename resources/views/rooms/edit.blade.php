@extends('layouts.home')
@section('title_page', 'Edit Data Kamar')
@section('content')

    <form action="{{ route('rooms.update', $room->id) }}" method="post">
        @csrf
        @method('PUT')
        <div class="container">
            <!-- Field Nama Kamar -->
            <div class="form-group">
                <label for="kamar_id">Nama Kamar</label>
                <select name="kamar_id" id="kamar_id" class="form-control @error('kamar_id') is-invalid @enderror">
                    <option value="">Pilih Kamar</option>
                    @foreach ($kamars as $kamar)
                        <option value="{{ $kamar->id }}" {{ $room->kamar_id == $kamar->id ? 'selected' : '' }}>
                            {{ $kamar->nama_kamar }}
                        </option>
                    @endforeach
                </select>
                @error('kamar_id')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <!-- Field Nama Santri -->
            <div class="form-group">
                <label for="santri_id">Nama Santri</label>
                <select name="santri_id" id="santri_id" class="form-control @error('santri_id') is-invalid @enderror">
                    <option value="">Pilih Santri</option>
                    @foreach ($santris as $santri)
                        <option value="{{ $santri->id }}" {{ $room->santri_id == $santri->id ? 'selected' : '' }}>
                            {{ $santri->name }}
                        </option>
                    @endforeach
                </select>
                @error('santri_id')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <!-- Tombol Submit dan Batal -->
            <div class="form-group mt-3">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('rooms.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </form>

@endsection
