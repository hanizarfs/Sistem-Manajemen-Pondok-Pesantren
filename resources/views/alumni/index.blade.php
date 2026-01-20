@extends('layouts.home')

@section('title_page', 'Data Alumni')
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
            <a href="{{ route('alumni.create') }}" class="btn btn-primary">Tambah Alumni</a><br><br>
        </div>
        <div class="col-md-4 mb-3">
            <form action="#" class="flex-sm">
                <div class="input-group">
                    <input type="text" name="keyword" class="form-control" placeholder="Search" value="{{ Request::get('keyword') }}">
                    <div class="input-group-append">
                        <button class="btn btn-primary mr-2 rounded-right" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                        <button onclick="window.location.href='{{ route('alumni.index') }}'" type="button" class="btn btn-md btn-secondary rounded">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover table-bordered">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>Nama Alumni</th>
                    <th>NISN</th>
                    <th>NISM</th>
                    <th>Program</th>
                    <th>Nama Kelas</th> <!-- Kolom Kelas baru ditambahkan -->
                    {{-- <th>Alamat</th>
                    <th>No Telp</th> --}}
                    <th width="13%">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($santris as $index => $result)
                    <tr>
                        <td>{{ $index + $santris->firstItem() }}</td>
                        <td>
                            <a href="{{ route('santri.show', $result->id) }}">
                                {{ $result->name }}
                            </a>
                        </td>
                        <td>{{ $result->nisn }}</td>
                        <td>{{ $result->nism }}</td>
                        <td>{{ $result->program }}</td>
                        <td>{{ $result->kelas }}</td> <!-- Menampilkan Nama Kelas -->
                        {{-- <td>{{ $result->alamat }}</td>
                        <td>{{ $result->no_telp }}</td> --}}
                        <td>
                            @if (Auth::user()->role == 'Administrator')
                                <a href="{{ route('alumni.edit', $result->id) }}" class="btn btn-sm btn-info" title="Edit">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <a href="javascript:void(0)" id="btn-delete" class="btn btn-sm btn-danger" onclick="deleteData('{{ $result->id }}')" data-toggle="modal" data-target="#deleteAlumniModal" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </a>
                            @else
                                <a href="{{ route('alumni.show', $result->id) }}" class="btn btn-sm btn-primary" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9">Tidak ada data alumni.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-2 float-left">
        <span class="ml-3">
            Data Keseluruhan:
            <span class="text-primary font-weight-bold">{{ DB::table('santris')->where('kelas', '12')->count() }}</span> Alumni telah terdaftar.
        </span>
    </div>
    <div class="mt-3 float-right">
        {{ $santris->links() }}
    </div>

@endsection

@section('modal')
    <!-- Modal Delete -->
    <div class="modal fade" id="deleteAlumniModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <form action="javascript:void(0)" id="deleteForm" method="post">
                @method('DELETE')
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="vcenter">Hapus Alumni</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p>Apakah anda yakin ingin menghapus alumni ini?</p>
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
            let url = '{{ route("alumni.destroy", ":id") }}';
            url = url.replace(':id', id);
            $("#deleteForm").attr('action', url);
        }
        function formSubmit() {
            $("#deleteForm").submit();
        }
    </script>
@endsection
