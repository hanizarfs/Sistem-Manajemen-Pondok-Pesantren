@extends('layouts.home')

@section('title_page', 'Tambah Nilai Rapot')

@section('content')
<form action="{{ route('nilai_mata_pelajarans.store') }}" method="POST">
    @csrf
    <div class="form-group">
        <label for="santri_id">Santri</label>
        <select name="santri_id" id="santri_id" class="form-control select2 @error('santri_id') is-invalid @enderror" required>
            <option></option>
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
        <label for="mata_pelajaran_id">Mata Pelajaran</label>
        <select name="mata_pelajaran_id" id="mata_pelajaran_id" class="form-control select2 @error('mata_pelajaran_id') is-invalid @enderror" required>
            <option></option>
            @foreach($mataPelajarans as $mataPelajaran)
                <option value="{{ $mataPelajaran->id }}" {{ old('mata_pelajaran_id') == $mataPelajaran->id ? 'selected' : '' }}>
                    {{ $mataPelajaran->nama }}
                </option>
            @endforeach
        </select>
        @error('mata_pelajaran_id')
            <span class="invalid-feedback" role="alert">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="tahun_pelajaran_id">Tahun Pelajaran</label>
        <select name="tahun_pelajaran_id" id="tahun_pelajaran_id" class="form-control select2 @error('tahun_pelajaran_id') is-invalid @enderror" required>
            <option></option>
            @foreach($tahunPelajarans as $tahun)
                <option value="{{ $tahun->id }}" {{ old('tahun_pelajaran_id') == $tahun->id ? 'selected' : '' }}>
                    {{ $tahun->tahun }}
                </option>
            @endforeach
        </select>
        @error('tahun_pelajaran_id')
            <span class="invalid-feedback" role="alert">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="semester">Semester</label>
        <select name="semester" id="semester" class="form-control @error('semester') is-invalid @enderror" required>
            <option value="Ganjil" {{ old('semester') == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
            <option value="Genap" {{ old('semester') == 'Genap' ? 'selected' : '' }}>Genap</option>
        </select>
        @error('semester')
            <span class="invalid-feedback" role="alert">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="nilai">Nilai</label>
        <input type="number" name="nilai" id="nilai" class="form-control @error('nilai') is-invalid @enderror" value="{{ old('nilai') }}" required>
        @error('nilai')
            <span class="invalid-feedback" role="alert">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="predikat">Predikat</label>
        <input type="text" name="predikat" id="predikat" class="form-control @error('predikat') is-invalid @enderror" value="{{ old('predikat') }}" required>
        @error('predikat')
            <span class="invalid-feedback" role="alert">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="deskripsi">Deskripsi</label>
        <textarea name="deskripsi" id="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi') }}</textarea>
        @error('deskripsi')
            <span class="invalid-feedback" role="alert">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-primary">Simpan Nilai Rapot</button>
        <a href="{{ route('nilai_mata_pelajarans.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</form>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('.select2').select2({
            placeholder: "Pilih...",
            allowClear: true
        });
    });
</script>
@endsection
