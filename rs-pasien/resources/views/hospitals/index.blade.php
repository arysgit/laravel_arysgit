@extends('layouts.app')
@section('title','Data Rumah Sakit')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Rumah Sakit</h4>
    <a href="{{ route('hospitals.create') }}" class="btn btn-primary">Tambah</a>
</div>

<div class="table-responsive">
    <table class="table table-bordered align-middle">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Email</th>
                <th>Telepon</th>
                <th width="130">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($hospitals as $h)
            <tr id="row-h-{{ $h->id }}">
                <td>{{ $h->id }}</td>
                <td>{{ $h->name }}</td>
                <td>{{ $h->address }}</td>
                <td>{{ $h->email }}</td>
                <td>{{ $h->phone }}</td>
                <td>
                      <a class="btn btn-sm btn-outline-info" href="{{ route('hospitals.show', $h) }}">Detail</a>

                    <a class="btn btn-sm btn-warning" href="{{ route('hospitals.edit',$h) }}">Edit</a>
                    <button class="btn btn-sm btn-danger" data-url="{{ route('hospitals.destroy',$h) }}"
                        onclick="ajaxDelete(this, ()=>$('#row-h-{{ $h->id }}').remove())">Hapus</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{ $hospitals->links() }}
@endsection
