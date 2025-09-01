@extends('layouts.app')
@section('title', 'Form Pasien')

@section('content')
<h4 class="mb-3">{{ $patient->exists ? 'Edit' : 'Tambah' }} Pasien</h4>

{{-- error summary (optional) --}}
@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $err)
        <li>{{ $err }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="POST" action="{{ $patient->exists ? route('patients.update', $patient) : route('patients.store') }}">
    @csrf
    @if ($patient->exists) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Nama Pasien</label>
            <input name="name" value="{{ old('name', $patient->name) }}" class="form-control" required>
            @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label">No Telp</label>
            <input name="phone" value="{{ old('phone', $patient->phone) }}" class="form-control">
            @error('phone') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-8">
            <label class="form-label">Alamat</label>
            <input name="address" value="{{ old('address', $patient->address) }}" class="form-control" required>
            @error('address') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>

        <div class="col-md-4">
            <label class="form-label">Rumah Sakit</label>
            <select name="hospital_id" class="form-select" required>
                <option value="">- pilih -</option>
                @foreach ($hospitals as $rs)
                <option value="{{ $rs->id }}" @selected(old('hospital_id', $patient->hospital_id) == $rs->id)>
                    {{ $rs->name }}
                </option>
                @endforeach
            </select>
            @error('hospital_id') <div class="text-danger small">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="mt-3">
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('patients.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</form>
@endsection