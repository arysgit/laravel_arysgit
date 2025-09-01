@extends('layouts.app')
@section('title','Data Pasien')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Pasien</h4>
    <a href="{{ route('patients.create') }}" class="btn btn-primary">Tambah</a>
</div>

<div class="row mb-3">
    <div class="col-md-4">
        <label class="form-label">Filter Rumah Sakit</label>
        <select id="filter-hospital" class="form-select">
            <option value="">Semua Rumah Sakit</option>
            @foreach($hospitals as $rs)
            <option value="{{ $rs->id }}">{{ $rs->name }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-bordered align-middle">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Nama Pasien</th>
                <th>Alamat</th>
                <th>No Telp</th>
                <th>Rumah Sakit</th>
                <th width="130">Aksi</th>
            </tr>
        </thead>
        <tbody id="patient-rows">
            @include('patients._rows', ['patients'=>$patients])
        </tbody>
    </table>
</div>


@push('scripts')
<script>
$('#filter-hospital').on('change', function() {
    const id = $(this).val();
    const url = id ? "{{ url('patients/filter') }}/" + id : "{{ route('patients.filter') }}";
    $('#patient-rows').html('<tr><td colspan="6">Memuat...</td></tr>');
    $.get(url, function(html) {
        $('#patient-rows').html(html);
    });
});
</script>
@endpush
@endsection