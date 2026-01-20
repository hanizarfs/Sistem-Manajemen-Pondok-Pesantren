@extends('layouts.home')
@section('title_page', 'Edit Kehadiran')
@section('content')
<form action="{{ route('kehadirans.update', $kehadiran->id) }}" method="POST">
    @method('PUT')
    @csrf
    <div class="form-group">
        <label for="santri_id">Santri</label>
        <select name="santri_id" id="santri_id" class="form-control select2 @error('santri_id') is-invalid @enderror" required>
            <option></option>
            @foreach($santris as $santri)
                <option value="{{ $santri->id }}" {{ $kehadiran->santri_id == $santri->id ? 'selected' : '' }}>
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
                <option value="{{ $mataPelajaran->id }}" {{ $kehadiran->mata_pelajaran_id == $mataPelajaran->id ? 'selected' : '' }}>
                    {{ $mataPelajaran->nama }}
                </option>
            @endforeach
        </select>
        @error('mata_pelajaran_id')
            <span class="invalid-feedback" role="alert">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="tanggal">Tanggal Kehadiran</label>
        <input type="date" name="tanggal" id="tanggal" class="form-control @error('tanggal') is-invalid @enderror" value="{{ old('tanggal', $kehadiran->tanggal) }}" required>
        @error('tanggal')
            <span class="invalid-feedback" role="alert">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="status_kehadiran">Status Kehadiran</label>
        <select name="status_kehadiran" id="status_kehadiran" class="form-control @error('status_kehadiran') is-invalid @enderror" required>
            <option value="Hadir" {{ $kehadiran->status_kehadiran == 'Hadir' ? 'selected' : '' }}>Hadir</option>
            <option value="Sakit" {{ $kehadiran->status_kehadiran == 'Sakit' ? 'selected' : '' }}>Sakit</option>
            <option value="Izin" {{ $kehadiran->status_kehadiran == 'Izin' ? 'selected' : '' }}>Izin</option>
            <option value="Tanpa Keterangan" {{ $kehadiran->status_kehadiran == 'Tanpa Keterangan' ? 'selected' : '' }}>Tanpa Keterangan</option>
        </select>
        @error('status_kehadiran')
            <span class="invalid-feedback" role="alert">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-primary">Update Kehadiran</button>
        <a href="{{ route('kehadirans.index') }}" class="btn btn-secondary">Kembali</a>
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
