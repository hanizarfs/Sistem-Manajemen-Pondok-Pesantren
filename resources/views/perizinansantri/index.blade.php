@extends('layouts.home')
@section('title_page', 'Data Perizinan Santri')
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
        <a href="{{ route('perizinansantri.create') }}" class="btn btn-primary">Tambah Perizinan</a><br><br>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-hover table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Santri</th>
                <th>Kelas</th>
                <th>Program</th>
                <th>Tahun Pelajaran</th>
                <th>Keperluan</th>
                <th>Waktu Mulai</th>
                <th>Waktu Selesai</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($perizinans as $perizinan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $perizinan->santri->name }}</td>
                    <td>{{ $perizinan->santri->kelas }}</td>
                    <td>{{ $perizinan->santri->program }}</td>
                    <td>{{ $perizinan->tahunPelajaran->tahun }}</td>
                    <td>{{ $perizinan->keperluan }}</td>
                    <td>{{ $perizinan->waktu_mulai }}</td>
                    <td>{{ $perizinan->waktu_selesai }}</td>
                    <td>{{ $perizinan->status }}</td>
                    <td>
                        <!-- Tombol Edit -->
                        <a href="{{ route('perizinansantri.edit', $perizinan) }}" class="btn btn-warning btn-sm" title="Edit">
                            <i class="fas fa-pen"></i>
                        </a>

                        <!-- Tombol Hapus dengan Modal -->
                        @if (Auth::user()->role == 'Administrator')
                            <a href="javascript:void(0)" class="btn btn-danger btn-sm"
                               onclick="deleteData('{{ $perizinan->id }}')"
                               data-toggle="modal"
                               data-target="#deletePerizinanModal"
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

<div class="mt-3">
    {{ $perizinans->links() }}
</div>

@endsection
@section('modal')
<!-- Modal Hapus Perizinan -->
<div class="modal fade" id="deletePerizinanModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form action="javascript:void(0)" id="deleteForm" method="post">
            @method('DELETE')
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="vcenter">Hapus Perizinan</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Apakah anda yakin ingin menghapus perizinan ini?</p>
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
        let url = '{{ route("perizinansantri.destroy", ":id") }}';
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
