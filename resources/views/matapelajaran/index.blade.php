@extends('layouts.home')
@section('title_page', 'Data Mata Pelajaran')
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
            <a href="{{ route('matapelajaran.create') }}" class="btn btn-primary">Tambah Mata Pelajaran</a><br><br>
        </div>
        <div class="col-md-4 mb-3">
            <form action="#" class="flex-sm">
                <div class="input-group">
                    <input type="text" name="keyword" class="form-control" placeholder="Search" value="{{ Request::get('keyword') }}">
                    <div class="input-group-append">
                        <button class="btn btn-primary mr-2 rounded-right" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                        <button onclick="window.location.href='{{ route('matapelajaran.index') }}'" type="button" class="btn btn-md btn-secondary rounded">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Data Mata Pelajaran -->
    <div class="table-responsive">
        <table class="table table-hover table-bordered">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>Nama Mata Pelajaran</th>
                    <th width="13%">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($mataPelajaran as $index => $result)
                    <tr>
                        <td>{{ $index + $mataPelajaran->firstItem() }}</td>
                        <td>
                            
                            {{ $result->nama }}
                      
                        </td>
                        <td>
                            @if (Auth::user()->role == 'Administrator')
                                <a href="{{ route('matapelajaran.edit', $result->id) }}" class="btn btn-sm btn-info" title="Edit">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <a href="javascript:void(0)" id="btn-delete" class="btn btn-sm btn-danger" onclick="deleteData('{{ $result->id }}')" data-toggle="modal" data-target="#deleteMataPelajaranModal" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </a>
                            @else
                                <a href="{{ route('matapelajaran.show', $result->id) }}" class="btn btn-sm btn-primary" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">Tidak ada data.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-2 float-left">
        <span class="ml-3">
            Data Keseluruhan:
            <span class="text-primary font-weight-bold">{{ DB::table('matapelajaran')->count() }}</span> Mata Pelajaran telah terdaftar.
        </span>
    </div>
    <div class="mt-3 float-right">
        {{ $mataPelajaran->links() }}
    </div>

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
