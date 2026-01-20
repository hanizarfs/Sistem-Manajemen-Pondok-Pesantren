@extends('layouts.home')

@section('title_page', 'Data Profil')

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
            <a href="{{ route('profil.create') }}" class="btn btn-primary">Tambah Profil</a><br><br>
        </div>
        <div class="col-md-4 mb-3">
            <form action="#" class="flex-sm">
                <div class="input-group">
                    <input type="text" name="keyword" class="form-control" placeholder="Search" value="{{ Request::get('keyword') }}">
                    <div class="input-group-append">
                        <button class="btn btn-primary mr-2 rounded-right" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                        <button onclick="window.location.href='{{ route('profil.index') }}'" type="button" class="btn btn-md btn-secondary rounded">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Data Profil -->
    <div class="table-responsive">
        <table class="table table-hover table-bordered">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>Logo</th>  <!-- Column for logo -->
                    <th>Nama Lembaga</th>
                    <th>Alamat</th>
                    <th>Nama Pimpinan</th>
                    <th>Nama Kepala Pengurus</th>
                    <th width="13%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($profils as $index => $profil)
                    <tr>
                        <td>{{ $index + $profils->firstItem() }}</td>
                        <td>
                            @if ($profil->logo)
                                <img src="{{ asset('storage/' . $profil->logo) }}" alt="Logo" width="50" height="50"> <!-- Display logo -->
                            @else
                                <span>No Logo</span> <!-- Fallback if no logo -->
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('profil.show', $profil->id) }}">
                                {{ $profil->nama_lembaga }}
                            </a>
                        </td>
                        <td>{{ $profil->alamat }}</td>
                        <td>{{ $profil->nama_pimpinan }}</td>
                        <td>{{ $profil->nama_kepala_pengurus }}</td>
                        <td>
                            <a href="{{ route('profil.show', $profil->id) }}" class="btn btn-sm btn-primary" title="Lihat">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('profil.edit', $profil->id) }}" class="btn btn-sm btn-info" title="Edit">
                                <i class="fas fa-pen"></i>
                            </a>
                            <a href="javascript:void(0)" class="btn btn-sm btn-danger" onclick="deleteData('{{ $profil->id }}')" data-toggle="modal" data-target="#deleteProfilModal" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </a>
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
            <span class="text-primary font-weight-bold">{{ $profils->total() }}</span> Profil telah terdaftar.
        </span>
    </div>
    <div class="mt-3 float-right">
        {{ $profils->links() }}
    </div>
@endsection

@section('modal')
    <!-- Modal Delete Profil -->
    <div class="modal fade" id="deleteProfilModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <form action="javascript:void(0)" id="deleteForm" method="post">
                @method('DELETE')
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Hapus Profil</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p>Apakah Anda yakin ingin menghapus profil ini?</p>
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
            let url = '{{ route("profil.destroy", ":id") }}';
            url = url.replace(':id', id);
            $("#deleteForm").attr('action', url);
        }
        function formSubmit() {
            $("#deleteForm").submit();
        }
    </script>
@endsection
