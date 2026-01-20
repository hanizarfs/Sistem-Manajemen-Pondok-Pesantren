@extends('layouts.home')

@section('title_page', 'Edit Jadwal Pelajaran')

@section('content')
<form action="{{ route('jadwal_pelajarans.update', $jadwalPelajaran->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label for="mata_pelajaran_id">Mata Pelajaran</label>
        <select name="mata_pelajaran_id" id="mata_pelajaran_id" class="form-control select2 @error('mata_pelajaran_id') is-invalid @enderror" required>
            <option></option> <!-- Empty option to not directly display any name -->
            @foreach($mataPelajarans as $mataPelajaran)
                <option value="{{ $mataPelajaran->id }}" {{ $jadwalPelajaran->mata_pelajaran_id == $mataPelajaran->id ? 'selected' : '' }}>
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
            @foreach($tahunPelajarans as $tahunPelajaran)
                <option value="{{ $tahunPelajaran->id }}" {{ $jadwalPelajaran->tahun_pelajaran_id == $tahunPelajaran->id ? 'selected' : '' }}>
                    {{ $tahunPelajaran->tahun }}
                </option>
            @endforeach
        </select>
        @error('tahun_pelajaran_id')
            <span class="invalid-feedback" role="alert">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="kelas_id">Kelas</label>
        <select name="kelas_id" id="kelas_id" class="form-control select2 @error('kelas_id') is-invalid @enderror" required>
            <option></option>
            @foreach($kelas as $kelasItem)
                <option value="{{ $kelasItem->id }}" {{ $jadwalPelajaran->kelas_id == $kelasItem->id ? 'selected' : '' }}>
                    {{ $kelasItem->nama_kelas }}
                </option>
            @endforeach
        </select>
        @error('kelas_id')
            <span class="invalid-feedback" role="alert">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="hari">Hari</label>
        <input type="text" name="hari" id="hari" class="form-control @error('hari') is-invalid @enderror" value="{{ old('hari', $jadwalPelajaran->hari) }}" required>
        @error('hari')
            <span class="invalid-feedback" role="alert">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="jam">Jam</label>
        <input type="text" name="jam" id="jam" class="form-control @error('jam') is-invalid @enderror" value="{{ old('jam', $jadwalPelajaran->jam) }}" required>
        @error('jam')
            <span class="invalid-feedback" role="alert">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="pengajar">Pengajar</label>
        <input type="text" name="pengajar" id="pengajar" class="form-control @error('pengajar') is-invalid @enderror" value="{{ old('pengajar', $jadwalPelajaran->pengajar) }}" required>
        @error('pengajar')
            <span class="invalid-feedback" role="alert">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-primary">Update Jadwal Pelajaran</button>
        <a href="{{ route('jadwal_pelajarans.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</form>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Initialize Select2 for all select dropdowns
        $('#mata_pelajaran_id, #tahun_pelajaran_id, #kelas_id').select2({
            placeholder: "Pilih...",
            allowClear: true
        });
    });
</script>
@endsection
