@extends('layouts.home')

@section('title_page', 'Edit Nilai Tahsin')

@section('content')
<form action="{{ route('nilai_tahsin.update', $nilaiTahsin->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label for="santri_id">Santri</label>
        <select name="santri_id" id="santri_id" class="form-control select2 @error('santri_id') is-invalid @enderror" required>
            <option></option> <!-- Empty option to avoid preselection -->
            @foreach($santris as $santri)
                <option value="{{ $santri->id }}" {{ $nilaiTahsin->santri_id == $santri->id ? 'selected' : '' }}>
                    {{ $santri->name }}
                </option>
            @endforeach
        </select>
        @error('santri_id')
            <span class="invalid-feedback" role="alert">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="tanggal">Tanggal</label>
        <input type="date" name="tanggal" id="tanggal" class="form-control @error('tanggal') is-invalid @enderror" value="{{ old('tanggal', $nilaiTahsin->tanggal) }}" required>
        @error('tanggal')
            <span class="invalid-feedback" role="alert">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="kegiatan">Kegiatan</label>
        <input type="text" name="kegiatan" id="kegiatan" class="form-control @error('kegiatan') is-invalid @enderror" value="{{ old('kegiatan', $nilaiTahsin->kegiatan) }}" required>
        @error('kegiatan')
            <span class="invalid-feedback" role="alert">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="keterangan">Keterangan</label>
        <textarea name="keterangan" id="keterangan" class="form-control @error('keterangan') is-invalid @enderror">{{ old('keterangan', $nilaiTahsin->keterangan) }}</textarea>
        @error('keterangan')
            <span class="invalid-feedback" role="alert">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="nilai">Nilai</label>
        <input type="number" name="nilai" id="nilai" class="form-control @error('nilai') is-invalid @enderror" value="{{ old('nilai', $nilaiTahsin->nilai) }}" required>
        @error('nilai')
            <span class="invalid-feedback" role="alert">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-primary">Update Nilai Tahsin</button>
        <a href="{{ route('nilai_tahsin.index') }}" class="btn btn-secondary">Kembali</a>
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
