@extends('layouts.home')
@section('title_page', 'Data Surat Keluar')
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
            <a href="{{ route('suratkeluar.create') }}" class="btn btn-primary">Tambah Surat Keluar</a><br><br>
        </div>
        <div class="col-md-4 mb-3">
            <form action="{{ route('suratkeluar.index') }}" method="get">
                <div class="input-group">
                    <input type="text" name="keyword" class="form-control" placeholder="Search"
                        value="{{ Request::get('keyword') }}">
                    <div class="input-group-append">
                        <button class="btn btn-primary mr-2 rounded-right" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                        <button onclick="window.location.href='{{ route('suratkeluar.index') }}'" type="button"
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
                    <th>No</th>
                    <th>Nomor Surat</th>
                    <th>Tanggal Surat</th>
                    <th>Tanggal Surat Keluar</th>
                    <th>Tujuan</th>
                    <th>Perihal</th>
                    <th>File Surat</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($suratKeluar as $index => $surat)
                    <tr>
                        <td>{{ $index + $suratKeluar->firstItem() }}</td>
                        <td>{{ $surat->nomor_surat }}</td>
                        <td>{{ \Carbon\Carbon::parse($surat->tanggal_surat)->format('d/m/Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($surat->tanggal_surat_keluar)->format('d/m/Y') }}</td>
                        <td>{{ $surat->tujuan }}</td>
                        <td>{{ $surat->perihal }}</td>
                        <td>
                            @if($surat->file_surat)
                              <a href="{{ url('storage/app/public/' . $surat->file_surat) }}" target="_blank" class="btn btn-sm btn-info">Lihat</a>


                            @else
                                <span class="text-danger">No File</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('suratkeluar.edit', $surat->id) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-pen"></i> Edit
                            </a>
                            <a href="javascript:void(0)" onclick="deleteData('{{ $surat->id }}')" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#deleteModal">
                                <i class="fas fa-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $suratKeluar->links() }}
@endsection
