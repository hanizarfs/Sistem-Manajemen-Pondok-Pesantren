@extends('layouts.home')
@section('title_page', 'Capaian Santri')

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
            <a href="{{ route('capaian_santris.create') }}" class="btn btn-primary">Tambah Capaian</a><br><br>
        </div>
        <div class="col-md-4 mb-3">
            <form action="#" method="GET">
                <div class="input-group">
                    <input type="text" name="keyword" class="form-control" placeholder="Search" value="{{ Request::get('keyword') }}">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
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
                    <th>Santri</th>
                    <th>Tanggal</th>
                    <th>Capaian</th>
                    <th>Deskripsi</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($capaianSantris as $index => $capaian)
                    <tr>
                        <td>{{ $index + $capaianSantris->firstItem() }}</td>
                        <td>{{ $capaian->santri->name }}</td>
                        <td>{{ $capaian->tanggal->format('d-m-Y') }}</td>
                        <td>{{ $capaian->capaian }}</td>
                        <td>{{ $capaian->deskripsi }}</td>
                        <td>
                            <a href="{{ route('capaian_santris.edit', $capaian->id) }}" class="btn btn-sm btn-info"><i class="fas fa-pen"></i></a>
                            <a href="javascript:void(0)" class="btn btn-sm btn-danger" onclick="deleteData('{{ $capaian->id }}')" data-toggle="modal" data-target="#deleteCapaianSantriModal"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">No records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3 float-right">
        {{ $capaianSantris->links() }}
    </div>
@endsection
