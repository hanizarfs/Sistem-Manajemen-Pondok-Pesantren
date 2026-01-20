@extends('layouts.home')

@section('title_page', 'Tambah Pelanggaran Santri')

@section('content')
    <form action="{{ route('pelanggaransantri.store') }}" method="post">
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



            <!-- Field Nama Pelanggaran -->
            <div class="form-group">
                <label for="nama_pelanggaran">Nama Pelanggaran</label>
                <input type="text" name="nama_pelanggaran" id="nama_pelanggaran" class="form-control @error('nama_pelanggaran') is-invalid @enderror" value="{{ old('nama_pelanggaran') }}">
                @error('nama_pelanggaran')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <!-- Field Hukuman -->
            <div class="form-group">
                <label for="hukuman">Hukuman</label>
                <input type="text" name="hukuman" id="hukuman" class="form-control @error('hukuman') is-invalid @enderror" value="{{ old('hukuman') }}">
                @error('hukuman')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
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
                    <option value="berjalan">Berjalan</option>
                    <option value="selesai">Selesai</option>
                </select>
                @error('status')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('pelanggaransantri.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </form>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const santriSelect = document.getElementById('santri_id');
        const kelasInput = document.getElementById('kelas');
        const programInput = document.getElementById('program');

        // Update kelas dan program ketika santri dipilih
        santriSelect.addEventListener('change', function() {
            const selectedOption = santriSelect.options[santriSelect.selectedIndex];

            // Set nilai kelas dan program ke input
            kelasInput.value = selectedOption.getAttribute('data-kelas');
            programInput.value = selectedOption.getAttribute('data-program');
        });
    });
</script>
@endsection
