{{-- File: resources/views/backend/user/index.blade.php --}}
@extends('backend.layouts.app')

@push('styles')
<style>
    table.dataTable thead th { font-size: 12px; text-transform: uppercase; letter-spacing: 0.4px; }
    table.dataTable tbody td { vertical-align: middle; font-size: 13px; }
    .dataTables_wrapper .dataTables_filter input,
    .dataTables_wrapper .dataTables_length select {
        border-radius: 6px; border: 1px solid #ced4da;
        font-size: 13px; padding: 4px 8px;
    }
</style>
@endpush

@section('content')

{{-- Breadcrumb --}}
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
        <li class="breadcrumb-item active">User</li>
    </ol>
</nav>

{{-- Tombol Tambah --}}
<div class="mb-3">
    <a href="{{ route('user.create') }}"
       class="btn btn-primary btn-sm"
       style="border-radius:6px; font-size:13px;">
        <i class="fa-solid fa-plus"></i> Tambah
    </a>
</div>

{{-- Tabel Data User --}}
<div class="card-bsi">
    <div class="card-header">Data User</div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="tabelUser" class="table table-bordered table-hover" style="width:100%">
                <thead class="thead-light">
                    <tr>
                        <th width="5%">No</th>
                        <th width="8%">Foto</th>
                        <th>Email</th>
                        <th>Nama</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $i => $user)
                    <tr>
                        <td>{{ $i + 1 }}</td>

                        {{-- Foto / Avatar --}}
                        <td>
                            @if($user->foto && file_exists(public_path('image/user/'.$user->foto)))
                                <img src="{{ asset('image/user/'.$user->foto) }}"
                                     class="tbl-foto" alt="foto {{ $user->nama }}">
                            @else
                                <div class="tbl-inisial">{{ $user->inisials }}</div>
                            @endif
                        </td>

                        <td>{{ $user->email }}</td>
                        <td>{{ $user->nama }}</td>

                        {{-- Badge Role --}}
                        <td>
                            <span class="{{ $user->role_badge }}">{{ $user->role_label }}</span>
                        </td>

                        {{-- Badge Status --}}
                        <td>
                            <span class="{{ $user->status_badge }}">{{ $user->status_label }}</span>
                        </td>

                        {{-- Aksi: Ubah & Hapus --}}
                        <td>
                            {{-- Tombol Ubah --}}
                            <a href="{{ route('user.edit', $user->id) }}"
                               class="btn btn-success btn-sm"
                               style="border-radius:5px; font-size:12px;">
                                <i class="fa-solid fa-pen-to-square"></i> Ubah
                            </a>

                            {{-- Tombol Hapus --}}
                            <button type="button"
                                    class="btn btn-danger btn-sm ml-1"
                                    style="border-radius:5px; font-size:12px;"
                                    onclick="konfirmasiHapus({{ $user->id }}, '{{ $user->nama }}')">
                                <i class="fa-solid fa-trash"></i> Hapus
                            </button>

                            {{-- Form hapus tersembunyi --}}
                            <form id="form-hapus-{{ $user->id }}"
                                  action="{{ route('user.destroy', $user->id) }}"
                                  method="POST"
                                  style="display:none;">
                                @csrf
                                @method('DELETE')
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted" style="padding:30px;">
                            <i class="fa-solid fa-inbox" style="font-size:24px;display:block;margin-bottom:8px;"></i>
                            Belum ada data user
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
$(document).ready(function () {
    // Inisialisasi DataTable
    $('#tabelUser').DataTable({
        language: {
            search:     'Search:',
            lengthMenu: 'Show _MENU_ entries',
            info:       'Showing _START_ to _END_ of _TOTAL_ entries',
            paginate: {
                previous: 'Previous',
                next:     'Next'
            }
        },
        order: [],  // Tidak ada sorting default
        columnDefs: [
            { orderable: false, targets: [0, 1, 6] }  // Kolom No, Foto, Aksi tidak bisa di-sort
        ]
    });
});

// Fungsi konfirmasi hapus dengan SweetAlert
function konfirmasiHapus(id, nama) {
    Swal.fire({
        title: 'Konfirmasi Hapus',
        html: 'Apakah anda yakin ingin menghapus user <strong>' + nama + '</strong>?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e74c3c',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fa-solid fa-trash"></i> Ya, Hapus!',
        cancelButtonText:  'Batal'
    }).then(function (result) {
        if (result.isConfirmed) {
            document.getElementById('form-hapus-' + id).submit();
        }
    });
}

// SweetAlert untuk pesan sukses dari session Laravel
@if(session('success'))
    $(document).ready(function() {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            html: '{!! addslashes(session('success')) !!}',
            confirmButtonColor: '#3498db',
            confirmButtonText: 'OK'
        });
    });
@endif
</script>
@endpush