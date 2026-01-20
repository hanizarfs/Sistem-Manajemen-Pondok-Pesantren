@extends('layouts.home')
@section('title_page','Edit Data Pengajar')
@section('content')

    <form action="{{ route('pengajar.update', $pengajar->id) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PATCH')
        <div class="container">
            <!-- Baris 1: NIK, Nama, Jenis Kelamin -->
            <div class="row">
                <!-- NIK -->
                <div class="col-sm">
                    <div class="form-group">
                        <label for="nik">NIK</label>
                        <input type="text" class="form-control @error('nik') is-invalid @enderror" name="nik" value="{{ old('nik', $pengajar->nik) }}">
                        @error('nik')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
                <!-- Nama Pengasuh -->
                <div class="col-sm">
                    <div class="form-group">
                        <label for="nama">Nama Pengasuh</label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" name="nama" value="{{ old('nama', $pengajar->nama) }}">
                        @error('nama')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
                <!-- Jenis Kelamin -->
                <div class="col-sm">
                    <div class="form-group">
                        <label for="jenis_kelamin">Jenis Kelamin</label>
                        <input type="text" class="form-control @error('jenis_kelamin') is-invalid @enderror" name="jenis_kelamin" value="{{ old('jenis_kelamin', $pengajar->jenis_kelamin) }}">
                        @error('jenis_kelamin')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Baris 2: Tanggal Lahir, Pendidikan, Alamat -->
            <div class="row">
                <!-- Tanggal Lahir -->
                <div class="col-sm">
                    <div class="form-group">
                        <label for="ttl">Tanggal Lahir</label>
                        <input type="date" class="form-control @error('ttl') is-invalid @enderror" name="ttl" value="{{ old('ttl', $pengajar->ttl) }}">
                        @error('ttl')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
                <!-- Pendidikan -->
                <div class="col-sm">
                    <div class="form-group">
                        <label for="pendidikan">Pendidikan</label>
                        <textarea class="form-control @error('pendidikan') is-invalid @enderror" name="pendidikan">{{ old('pendidikan', $pengajar->pendidikan) }}</textarea>
                        @error('pendidikan')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
                <!-- Alamat -->
                <div class="col-sm">
                    <div class="form-group">
                        <label for="alamat">Alamat</label>
                        <textarea class="form-control @error('alamat') is-invalid @enderror" name="alamat">{{ old('alamat', $pengajar->alamat) }}</textarea>
                        @error('alamat')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Baris 3: No. HP, Foto, dan Preview Foto -->
            <div class="row">
                <!-- No. HP -->
                <div class="col-sm">
                    <div class="form-group">
                        <label for="no_hp">No. HP</label>
                        <input type="tel" class="form-control @error('no_hp') is-invalid @enderror" name="no_hp" value="{{ old('no_hp', $pengajar->no_hp) }}">
                        @error('no_hp')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
                <!-- Foto -->
                <div class="col-sm">
                    <div class="form-group">
                        <label for="photo">Foto</label>
                        <input type="file" class="form-control-file @error('photo') is-invalid @enderror" name="photo">
                        <span class="text-small text-danger font-italic">File extension only: jpg, jpeg, png | Max Upload Image is 2048 Kb</span>
                        @error('photo')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Tombol Submit dan Batal -->
            <div class="form-group mt-3">
                <button class="btn btn-primary">Update</button>
                <a href="{{ route('pengasuh.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </form>

@endsection
