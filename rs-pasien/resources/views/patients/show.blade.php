@extends('layouts.app')
@section('title', 'Detail Pasien')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('patients.index') }}">Pasien</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $patient->name }}</li>
    </ol>
</nav>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <strong>Detail Pasien</strong>
        <div>
            <a href="{{ route('patients.edit', $patient) }}" class="btn btn-sm btn-warning">Edit</a>
            <button class="btn btn-sm btn-danger" data-url="{{ route('patients.destroy', $patient) }}"
                data-redirect="{{ route('patients.index') }}" onclick="onDeleteRedirect(this)">
                Hapus
            </button>

        </div>
    </div>
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Nama</dt>
            <dd class="col-sm-9">{{ $patient->name }}</dd>
            <dt class="col-sm-3">Alamat</dt>
            <dd class="col-sm-9">{{ $patient->address }}</dd>
            <dt class="col-sm-3">No Telp</dt>
            <dd class="col-sm-9">{{ $patient->phone ?? '—' }}</dd>
            <dt class="col-sm-3">Rumah Sakit</dt>
            <dd class="col-sm-9">
                @if($patient->hospital)
                <a href="{{ route('hospitals.show', $patient->hospital) }}">
                    {{ $patient->hospital->name }}
                </a>
                @else
                <em>—</em>
                @endif
            </dd>
            <dt class="col-sm-3">Dibuat</dt>
            <dd class="col-sm-9">{{ $patient->created_at }}</dd>
            <dt class="col-sm-3">Diubah</dt>
            <dd class="col-sm-9">{{ $patient->updated_at }}</dd>
        </dl>
    </div>
</div>

<div class="mt-3 d-flex gap-2">
    <a href="{{ route('patients.index') }}" class="btn btn-secondary">Kembali</a>
    @if($patient->hospital)
    <a href="{{ route('hospitals.show', $patient->hospital) }}" class="btn btn-outline-primary">
        Lihat RS: {{ $patient->hospital->name }}
    </a>
    @endif
</div>
@endsection