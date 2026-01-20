@extends('layouts.home')
@section('title_page', 'Tambah Perizinan Santri')
@section('content')

<form action="{{ route('perizinansantri.store') }}" method="post">
    @csrf
    <div class="container">
        <!-- Field Nama Santri -->
        <div class="form-group">
            <label for="santri_id">Nama Santri</label>
            <select name="santri_id" id="santri_id" class="form-control">
                <option value="">Pilih Santri</option>
                @foreach ($santris as $santri)
                    <option value="{{ $santri->id }}"
                            data-kelas="{{ $santri->kelas }}"
                            data-program="{{ $santri->program }}">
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

        <!-- Field Kelas Santri -->
        <div class="form-group">
            <label for="kelas">Kelas</label>
            <input type="text" name="kelas" id="kelas" class="form-control" readonly>
        </div>

        <div class="form-group">
            <label for="program">Program</label>
            <input type="text" name="program" id="program" class="form-control" readonly>
        </div>


        <!-- Field Tahun Pelajaran -->
        <div class="form-group">
            <label for="tahun_pelajaran_id">Tahun Pelajaran</label>
            <select name="tahun_pelajaran_id" id="tahun_pelajaran_id" class="form-control @error('tahun_pelajaran_id') is-invalid @enderror">
                <option value="">Pilih Tahun Pelajaran</option>
                @foreach ($tahunPelajarans as $tahun)
                    <option value="{{ $tahun->id }}">{{ $tahun->tahun }}</option>
                @endforeach
            </select>
            @error('tahun_pelajaran_id')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <!-- Field Keperluan -->
        <div class="form-group">
            <label for="keperluan">Keperluan</label>
            <input type="text" name="keperluan" class="form-control @error('keperluan') is-invalid @enderror" value="{{ old('keperluan') }}">
            @error('keperluan')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <!-- Field Waktu Mulai -->
        <div class="form-group">
            <label for="waktu_mulai">Waktu Mulai</label>
            <input type="datetime-local" name="waktu_mulai" class="form-control @error('waktu_mulai') is-invalid @enderror" value="{{ old('waktu_mulai') }}">
            @error('waktu_mulai')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <!-- Field Waktu Selesai -->
        <div class="form-group">
            <label for="waktu_selesai">Waktu Selesai</label>
            <input type="datetime-local" name="waktu_selesai" class="form-control @error('waktu_selesai') is-invalid @enderror" value="{{ old('waktu_selesai') }}">
            @error('waktu_selesai')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <!-- Status -->
        <div class="form-group">
            <label for="status">Status</label>
            <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                <option value="sesuai">Sesuai</option>
                <option value="terlambat">Terlambat</option>
            </select>
            @error('status')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('perizinansantri.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</form>

@section('scripts')
<script>
 document.addEventListener('DOMContentLoaded', function() {
    const santriSelect = document.getElementById('santri_id');
    const kelasInput   = document.getElementById('kelas');
    const programInput = document.getElementById('program');

    santriSelect.addEventListener('change', function() {
        const selectedOption = santriSelect.options[santriSelect.selectedIndex];
        // Baca nilai dari atribut data-kelas dan data-program
        const kelasValue   = selectedOption.getAttribute('data-kelas') || '';
        const programValue = selectedOption.getAttribute('data-program') || '';

        // Set nilai pada input Kelas dan Program
        kelasInput.value   = kelasValue;
        programInput.value = programValue;
    });
});
</script>
@endsection


@endsection
