@forelse($patients as $p)
<tr id="row-p-{{ $p->id }}">
    <td>{{ $p->id }}</td>
    <td>{{ $p->name }}</td>
    <td>{{ $p->address }}</td>
    <td>{{ $p->phone }}</td>
    <td>{{ $p->hospital?->name }}</td>
    <td>
        <a class="btn btn-sm btn-outline-info" href="{{ route('patients.show', $p) }}">Detail</a>

        <a href="{{ route('patients.edit',$p) }}" class="btn btn-sm btn-warning">Edit</a>
        <button class="btn btn-sm btn-danger" data-url="{{ route('patients.destroy',$p) }}"
            onclick="ajaxDelete(this, ()=>$('#row-p-{{ $p->id }}').remove())">Hapus</button>
    </td>
</tr>
@empty
<tr>
    <td colspan="6" class="text-center text-muted">Tidak ada data</td>
</tr>
@endforelse