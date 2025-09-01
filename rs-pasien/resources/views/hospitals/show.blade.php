@extends('layouts.app')
@section('title', 'Detail Rumah Sakit')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('hospitals.index') }}">Rumah Sakit</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $hospital->name }}</li>
    </ol>
</nav>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <strong>Detail Rumah Sakit</strong>
        <div>
            <a href="{{ route('hospitals.edit', $hospital) }}" class="btn btn-sm btn-warning">Edit</a>


        </div>
    </div>
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Nama</dt>
            <dd class="col-sm-9">{{ $hospital->name }}</dd>
            <dt class="col-sm-3">Alamat</dt>
            <dd class="col-sm-9">{{ $hospital->address }}</dd>
            <dt class="col-sm-3">Email</dt>
            <dd class="col-sm-9">{{ $hospital->email ?? '—' }}</dd>
            <dt class="col-sm-3">Telepon</dt>
            <dd class="col-sm-9">{{ $hospital->phone ?? '—' }}</dd>
            <dt class="col-sm-3">Jumlah Pasien</dt>
            <dd class="col-sm-9">{{ $hospital->patients_count }}</dd>
            <dt class="col-sm-3">Dibuat</dt>
            <dd class="col-sm-9">{{ $hospital->created_at }}</dd>
            <dt class="col-sm-3">Diubah</dt>
            <dd class="col-sm-9">{{ $hospital->updated_at }}</dd>
        </dl>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-2">
    <h5 class="mb-0">Pasien di {{ $hospital->name }}</h5>
    <a class="btn btn-primary" href="{{ route('patients.create', ['hospital_id' => $hospital->id]) }}">
        Tambah Pasien di RS ini
    </a>
</div>

<div class="table-responsive">
    <table class="table table-bordered align-middle">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Nama Pasien</th>
                <th>Alamat</th>
                <th>No Telp</th>
                <th width="160">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($patients as $p)
            <tr id="row-p-{{ $p->id }}">
                <td>{{ $p->id }}</td>
                <td><a href="{{ route('patients.show', $p) }}">{{ $p->name }}</a></td>
                <td>{{ $p->address }}</td>
                <td>{{ $p->phone }}</td>
                <td>
                    <a href="{{ route('patients.edit', $p) }}" class="btn btn-sm btn-warning">Edit</a>
                    <button class="btn btn-sm btn-danger" data-url="{{ route('patients.destroy', $p) }}"
                        onclick="ajaxDelete(this, ()=>$('#row-p-{{ $p->id }}').remove())">
                        Hapus
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center text-muted">Belum ada pasien.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $patients->links() }}

<div class="mt-3">
    <a href="{{ route('hospitals.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection
