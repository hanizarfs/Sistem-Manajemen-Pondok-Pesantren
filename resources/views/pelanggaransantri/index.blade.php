@extends('layouts.home')
@section('title_page', 'Daftar Pelanggaran Santri')
@section('content')

@if (Session::has('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ Session::get('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif


<div class="row">
    <div class="col-md-8">
        <a href="{{ route('pelanggaransantri.create') }}" class="btn btn-primary">Tambah Pelanggaran </a><br><br>
    </div>
</div>


        <!-- Tabel Pelanggaran Santri -->
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Santri</th>
                        <th>Kelas</th>
                        <th>Program</th>
                        <th>Nama Pelanggaran</th>
                        <th>Hukuman</th>
                        <th>Tahun Pelajaran</th>
                        <th>Waktu Mulai</th>
                        <th>Waktu Selesai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pelanggarans as $index => $pelanggaran)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $pelanggaran->santri->name }}</td>  <!-- Menampilkan Nama Santri -->
                            <td>{{ $pelanggaran->santri->kelas }}</td>  <!-- Menampilkan Kelas Santri -->
                            <td>{{ $pelanggaran->santri->program }}</td>  <!-- Menampilkan Program Santri -->
                            <td>{{ $pelanggaran->nama_pelanggaran }}</td>  <!-- Menampilkan Nama Pelanggaran -->
                            <td>{{ $pelanggaran->hukuman }}</td>  <!-- Menampilkan Hukuman -->
                            <td>{{ $pelanggaran->tahunPelajaran->tahun }}</td>  <!-- Menampilkan Tahun Pelajaran -->
                            <td>{{ $pelanggaran->waktu_mulai }}</td>  <!-- Menampilkan Waktu Mulai -->
                            <td>{{ $pelanggaran->waktu_selesai }}</td>  <!-- Menampilkan Waktu Selesai -->
                            <td>{{ $pelanggaran->status }}</td>  <!-- Menampilkan Status -->
                            <td>
                                <!-- Tombol Edit -->
                                <a href="{{ route('pelanggaransantri.edit', $pelanggaran) }}" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="fas fa-pen"></i>
                                </a>

                                <!-- Tombol Hapus dengan Modal -->
                                @if (Auth::user()->role == 'Administrator')
                                    <a href="javascript:void(0)" class="btn btn-danger btn-sm"
                                       onclick="deleteData('{{ $pelanggaran->id }}')"
                                       data-toggle="modal"
                                       data-target="#deletePelanggaranModal"
                                       title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                @endif
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-3">
            {{ $pelanggarans->links() }}
        </div>
    </div>
@endsection

@section('modal')
<!-- Modal Hapus Pelanggaran -->
<div class="modal fade" id="deletePelanggaranModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form action="javascript:void(0)" id="deleteForm" method="post">
            @method('DELETE')
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="vcenter">Hapus Pelanggaran</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Apakah anda yakin ingin menghapus pelanggaran ini?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" onclick="formSubmit()" class="btn btn-danger">Hapus</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('script')
<script>
    function deleteData(id) {
        // Menentukan URL penghapusan berdasarkan ID perizinan
        let url = '{{ route("pelanggaransantri.destroy", ":id") }}';
        url = url.replace(':id', id);

        // Menetapkan action form dengan URL penghapusan yang benar
        $("#deleteForm").attr('action', url);
    }

    function formSubmit() {
        // Mengirimkan form penghapusan
        $("#deleteForm").submit();
    }
</script>
@endsection

