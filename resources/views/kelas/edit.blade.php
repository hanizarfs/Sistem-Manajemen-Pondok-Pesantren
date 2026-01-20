// resources/views/kelas/edit.blade.php
@extends('layouts.home')

@section('title_page', 'Edit Data Kelas')

@section('content')
<form action="{{ route('kelas.update', $kelas->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="form-group">
        <label for="nama_kelas">Nama Kelas</label>
        <input type="text" name="nama_kelas" id="nama_kelas" class="form-control @error('nama_kelas') is-invalid @enderror" value="{{ old('nama_kelas', $kelas->nama_kelas) }}" required>
        @error('nama_kelas')
            <span class="invalid-feedback" role="alert">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="santri_id">Santri</label>
        <select name="santri_id" id="santri_id" class="form-control select2 @error('santri_id') is-invalid @enderror" required>
            <option></option> <!-- Empty option to not directly display any name -->
            @foreach($santris as $santri)
                <option value="{{ $santri->id }}" {{ old('santri_id') == $santri->id ? 'selected' : '' }}>
                    {{ $santri->name }}
                </option>
            @endforeach
        </select>
        @error('santri_id')
            <span class="invalid-feedback" role="alert">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-primary">Update Kelas</button>
        <a href="{{ route('kelas.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</form>
@endsection
