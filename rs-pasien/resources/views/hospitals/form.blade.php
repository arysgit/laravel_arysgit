@extends('layouts.app')
@section('title', ($hospital->exists ? 'Edit' : 'Tambah').' Rumah Sakit')

@section('content')
<h4 class="mb-3">{{ $hospital->exists ? 'Edit' : 'Tambah' }} Rumah Sakit</h4>
<form method="POST" action="{{ $hospital->exists ? route('hospitals.update',$hospital) : route('hospitals.store') }}">
    @csrf @if($hospital->exists) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Nama</label>
            <input name="name" value="{{ old('name',$hospital->name) }}" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Email</label>
            <input name="email" value="{{ old('email',$hospital->email) }}" class="form-control" type="email">
        </div>
        <div class="col-md-8">
            <label class="form-label">Alamat</label>
            <input name="address" value="{{ old('address',$hospital->address) }}" class="form-control" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Telepon</label>
            <input name="phone" value="{{ old('phone',$hospital->phone) }}" class="form-control">
        </div>
    </div>

    <div class="mt-3">
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('hospitals.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</form>
@endsection