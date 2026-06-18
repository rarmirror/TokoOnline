{{-- File: resources/views/backend/v_user/index.blade.php --}}
@extends('backend.layouts.app')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
        <li class="breadcrumb-item active">User</li>
    </ol>
</nav>

<div class="mb-3">
    <a href="{{ route('user.create') }}" class="btn btn-primary btn-sm" style="border-radius:6px;font-size:13px;">
        <i class="fa-solid fa-plus"></i> Tambah
    </a>
</div>

<div class="card-bsi">
    <div class="card-header">Data User</div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="zero_config" class="table table-striped table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Email</th>
                        <th>Nama</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($index as $row)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if($row->foto && file_exists(public_path('storage/img-user/'.$row->foto)))
                                <img src="{{ asset('storage/img-user/'.$row->foto) }}" class="tbl-foto" alt="">
                            @else
                                <div class="tbl-inisial">{{ $row->inisials }}</div>
                            @endif
                        </td>
                        <td>{{ $row->email }}</td>
                        <td>{{ $row->nama }}</td>
                        <td><span class="{{ $row->role_badge }}">{{ $row->role_label }}</span></td>
                        <td><span class="{{ $row->status_badge }}">{{ $row->status_label }}</span></td>
                        <td>
                            <a href="{{ route('user.edit', $row->id) }}" class="btn btn-success btn-sm" style="border-radius:5px;font-size:12px;">
                                <i class="fa-solid fa-pen-to-square"></i> Ubah
                            </a>
                            <button type="button" class="btn btn-danger btn-sm ml-1" style="border-radius:5px;font-size:12px;"
                                    onclick="konfirmasiHapus({{ $row->id }}, '{{ $row->nama }}')">
                                <i class="fa-solid fa-trash"></i> Hapus
                            </button>
                            <form id="form-hapus-{{ $row->id }}" action="{{ route('user.destroy', $row->id) }}" method="POST" style="display:none;">
                                @csrf @method('DELETE')
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $('#zero_config').DataTable({
        language: { search: 'Search:', lengthMenu: 'Show _MENU_ entries', info: 'Showing _START_ to _END_ of _TOTAL_ entries', paginate: { previous: 'Previous', next: 'Next' } },
        order: [], columnDefs: [{ orderable: false, targets: [0, 1, 6] }]
    });
});
function konfirmasiHapus(id, nama) {
    Swal.fire({ title: 'Konfirmasi Hapus Data?', html: 'Data yang dihapus <strong>' + nama + '</strong> tidak dapat dikembalikan!', icon: 'warning', showCancelButton: true, confirmButtonColor: '#e74c3c', cancelButtonColor: '#6c757d', confirmButtonText: 'Ya, dihapus', cancelButtonText: 'Batal' })
    .then(function (result) { if (result.isConfirmed) { document.getElementById('form-hapus-' + id).submit(); } });
}
@if(session('success'))
Swal.fire({ icon: 'success', title: 'Berhasil!', text: '{{ session('success') }}', confirmButtonColor: '#3498db', confirmButtonText: 'OK' });
@endif
</script>
@endpush
