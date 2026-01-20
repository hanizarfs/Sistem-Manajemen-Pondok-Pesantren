@extends('layouts.home')

@section('title_page', 'Data Jadwal Pelajaran')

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
            <a href="{{ route('jadwal_pelajarans.create') }}" class="btn btn-primary">Tambah Jadwal Pelajaran</a><br><br>
        </div>
        <div class="col-md-4 mb-3">
            <form action="#" class="flex-sm">
                <div class="input-group">
                    <input type="text" name="keyword" class="form-control" placeholder="Search" value="{{ Request::get('keyword') }}">
                    <div class="input-group-append">
                        <button class="btn btn-primary mr-2 rounded-right" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                        <button onclick="window.location.href='{{ route('jadwal_pelajarans.index') }}'" type="button" class="btn btn-md btn-secondary rounded">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Data Jadwal Pelajaran -->
    <div class="table-responsive">
        <table class="table table-hover table-bordered">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>Mata Pelajaran</th>
                    <th>Tahun Pelajaran</th>
                    <th>Kelas</th>
                    <th>Hari</th>
                    <th>Jam</th>
                    <th>Nama Pengajar</th>
                    <th width="13%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($jadwalPelajarans as $index => $jadwal)
                    <tr>
                        <td>{{ $index + $jadwalPelajarans->firstItem() }}</td>
                        <td>{{ $jadwal->mataPelajaran->nama }}</td>
                        <td>{{ $jadwal->tahunPelajaran->tahun }}</td>
                        <td>{{ $jadwal->kelas->nama_kelas }}</td>
                        <td>{{ $jadwal->hari }}</td>
                        <td>{{ $jadwal->jam }}</td>
                        <td>{{ $jadwal->pengajar }}</td>
                        <td>
                            <a href="{{ route('jadwal_pelajarans.show', $jadwal->id) }}" class="btn btn-sm btn-primary" title="Lihat">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('jadwal_pelajarans.edit', $jadwal->id) }}" class="btn btn-sm btn-info" title="Edit">
                                <i class="fas fa-pen"></i>
                            </a>
                            <form action="{{ route('jadwal_pelajarans.destroy', $jadwal->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus jadwal pelajaran ini?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">Tidak ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-2 float-left">
        <span class="ml-3">
            Data Keseluruhan:
            <span class="text-primary font-weight-bold">{{ $jadwalPelajarans->total() }}</span> Jadwal Pelajaran telah terdaftar.
        </span>
    </div>
    <div class="mt-3 float-right">
        {{ $jadwalPelajarans->links() }}
    </div>
@endsection

@section('script')
    <script>
        // Optional: Add any JavaScript here if you need to handle additional functionalities like deleting with a confirmation modal.
    </script>
@endsection

@section('modal')
    <!-- Modal Delete -->
    <div class="modal fade" id="deleteMataPelajaranModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <form action="javascript:void(0)" id="deleteForm" method="post">
                @method('DELETE')
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="vcenter">Hapus Mata Pelajaran</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p>Apakah anda yakin ingin menghapus mata pelajaran ini?</p>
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
            let url = '{{ route("matapelajaran.destroy", ":id") }}';
            url = url.replace(':id', id);
            $("#deleteForm").attr('action', url);
        }
        function formSubmit() {
            $("#deleteForm").submit();
        }
    </script>
@endsection
