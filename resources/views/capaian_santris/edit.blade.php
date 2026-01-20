@extends('layouts.home')

@section('title_page', 'Edit Capaian Santri')

@section('content')
<form action="{{ route('capaian_santris.update', $capaianSantri->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label for="santri_id">Santri</label>
        <select name="santri_id" id="santri_id" class="form-control select2 @error('santri_id') is-invalid @enderror" required>
            <option></option> <!-- Empty option to not directly display any name -->
            @foreach($santris as $santri)
                <option value="{{ $santri->id }}" {{ old('santri_id', $capaianSantri->santri_id) == $santri->id ? 'selected' : '' }}>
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
        <input type="date" name="tanggal" id="tanggal" class="form-control @error('tanggal') is-invalid @enderror" value="{{ old('tanggal', $capaianSantri->tanggal) }}" required>
        @error('tanggal')
            <span class="invalid-feedback" role="alert">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="capaian">Capaian</label>
        <input type="text" name="capaian" id="capaian" class="form-control @error('capaian') is-invalid @enderror" value="{{ old('capaian', $capaianSantri->capaian) }}" required>
        @error('capaian')
            <span class="invalid-feedback" role="alert">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="deskripsi">Deskripsi</label>
        <textarea name="deskripsi" id="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" required>{{ old('deskripsi', $capaianSantri->deskripsi) }}</textarea>
        @error('deskripsi')
            <span class="invalid-feedback" role="alert">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-primary">Update Capaian Santri</button>
        <a href="{{ route('capaian_santris.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</form>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Initialize Select2 for the santri select dropdown
        $('#santri_id').select2({
            placeholder: "Pilih Santri",
            allowClear: true
        });
    });
</script>
@endsection
