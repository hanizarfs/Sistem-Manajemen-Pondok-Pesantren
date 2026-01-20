@extends('layouts.home')
@section('title_page', 'Data Surat Masuk')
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
            <a href="{{ route('suratmasuk.create') }}" class="btn btn-primary">Tambah Surat Masuk</a><br><br>
        </div>
        <div class="col-md-4 mb-3">
            <form action="{{ route('suratmasuk.index') }}" method="get">
                <div class="input-group">
                    <input type="text" name="keyword" class="form-control" placeholder="Search"
                        value="{{ Request::get('keyword') }}">
                    <div class="input-group-append">
                        <button class="btn btn-primary mr-2 rounded-right" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                        <button onclick="window.location.href='{{ route('suratmasuk.index') }}'" type="button"
                            class="btn btn-md btn-secondary rounded">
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
                    <th>No Surat</th>
                    <th>Tanggal Surat</th>
                    <th>Tanggal Masuk</th> <!-- Kolom baru -->
                    <th>Pengirim</th>
                    <th>Perihal</th>
                    <th>File Surat</th>
                    <th width="15%">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($suratMasuk as $index => $surat)
                    <tr>
                        <td>{{ $index + $suratMasuk->firstItem() }}</td>
                        <td>{{ $surat->nomor_surat }}</td>
                        <td>{{ \Carbon\Carbon::parse($surat->tanggal_surat)->format('d/m/Y') }}</td>
                        <td>{{ $surat->tanggal_masuk ? \Carbon\Carbon::parse($surat->tanggal_masuk)->format('d/m/Y') : 'Belum diterima' }}</td> <!-- Menampilkan tanggal masuk -->
                        <td>{{ $surat->pengirim }}</td>
                        <td>{{ $surat->perihal }}</td>
                        <td>
                            @if($surat->file_surat)
                                <a href="{{ asset('storage/' . $surat->file_surat) }}" target="_blank" class="btn btn-sm btn-info">Lihat</a>
                            @else
                                <span class="text-danger">No File</span>
                            @endif
                        </td>
                        <td>
                            @if (Auth::user()->role == 'Administrator')
                                <a href="{{ route('suratmasuk.edit', $surat->id) }}" class="btn btn-sm btn-info" title="Edit">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <a href="javascript:void(0)" id="btn-delete" class="btn btn-sm btn-danger"
                                    onclick="deleteData('{{ $surat->id }}')" data-toggle="modal"
                                    data-target="#deleteSuratMasukModal" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </a>
                            @else
                                <a href="{{ route('suratmasuk.show', $surat->id) }}" class="btn btn-sm btn-primary"
                                    title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">Tidak ada data surat masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-2 float-left">
        <span class="ml-3">
            Data Keseluruhan:
            <span class="text-primary font-weight-bold">{{ DB::table('surat_masuk')->count() }}</span> Surat Masuk telah terdaftar.
        </span>
    </div>
    <div class="mt-3 float-right">
        {{ $suratMasuk->links() }}
    </div>

@endsection

@section('modal')
    <!-- Modal Delete -->
    <div class="modal fade" id="deleteSuratMasukModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <form action="javascript:void(0)" id="deleteForm" method="post">
                @method('DELETE')
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="vcenter">Hapus Surat Masuk</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p>Apakah Anda yakin ingin menghapus surat masuk ini?</p>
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
            let url = '{{ route("suratmasuk.destroy", ":id") }}';
            url = url.replace(':id', id);
            $("#deleteForm").attr('action', url);
        }

        function formSubmit() {
            $("#deleteForm").submit();
        }
    </script>
@endsection
