{{-- File: resources/views/backend/v_kategori/index.blade.php --}}
{{-- Sesuai modul Minggu Ke-9 hal.117-118 --}}
@extends('backend.layouts.app')

@push('styles')
<style>
    table.dataTable thead th { font-size: 12px; text-transform: uppercase; letter-spacing: 0.4px; }
    table.dataTable tbody td { vertical-align: middle; font-size: 13px; }
    .dataTables_wrapper .dataTables_filter input,
    .dataTables_wrapper .dataTables_length select {
        border-radius: 6px; border: 1px solid #ced4da; font-size: 13px; padding: 4px 8px;
    }
</style>
@endpush

@section('content')

{{-- Breadcrumb --}}
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
        <li class="breadcrumb-item active">{{ $judul }}</li>
    </ol>
</nav>

{{-- Tombol Tambah --}}
<div class="mb-3">
    <a href="{{ route('kategori.create') }}"
       class="btn btn-primary btn-sm"
       style="border-radius:6px; font-size:13px;">
        <i class="fa-solid fa-plus"></i> Tambah
    </a>
</div>

{{-- Card Tabel Data Kategori --}}
<div class="card-bsi">
    <div class="card-header">Data {{ $judul }}</div>
    <div class="card-body">
        <div class="table-responsive">

            {{--
                DataTable sesuai modul hal.117
                id="zero_config" → sesuai nama yang dipakai modul
                Kolom: No | Nama Kategori | Aksi
            --}}
            <table id="zero_config" class="table table-striped table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th width="8%">No</th>
                        <th>Nama Kategori</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Loop data kategori sesuai modul ($index dari controller) --}}
                    @forelse ($index as $row)
                    <tr>
                        {{-- $loop->iteration → nomor urut otomatis dari Laravel --}}
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $row->nama_kategori }}</td>
                        <td>
                            {{-- Tombol Ubah --}}
                            <a href="{{ route('kategori.edit', $row->id) }}" title="Ubah Data">
                                <button type="button"
                                        class="btn btn-success btn-sm"
                                        style="border-radius:5px; font-size:12px;">
                                    <i class="fa-solid fa-pen-to-square"></i> Ubah
                                </button>
                            </a>

                            {{-- Tombol Hapus dengan SweetAlert konfirmasi --}}
                            <button type="button"
                                    class="btn btn-danger btn-sm ml-1"
                                    style="border-radius:5px; font-size:12px;"
                                    onclick="konfirmasiHapus({{ $row->id }}, '{{ $row->nama_kategori }}')">
                                <i class="fa-solid fa-trash"></i> Hapus
                            </button>

                            {{-- Form hapus tersembunyi (sesuai modul hal.117) --}}
                            {{--
                                Sesuai modul: @method('delete') dan @csrf
                                di dalam form inline
                            --}}
                            <form id="form-hapus-{{ $row->id }}"
                                  method="POST"
                                  action="{{ route('kategori.destroy', $row->id) }}"
                                  style="display: inline-block;">
                                @method('delete')
                                @csrf
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted" style="padding:30px;">
                            <i class="fa-solid fa-inbox" style="font-size:22px;display:block;margin-bottom:8px;"></i>
                            Belum ada data kategori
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
    // id="zero_config" sesuai nama di modul
    $('#zero_config').DataTable({
        language: {
            search:     'Search:',
            lengthMenu: 'Show _MENU_ entries',
            info:       'Showing _START_ to _END_ of _TOTAL_ entries',
            paginate: {
                previous: 'Previous',
                next:     'Next'
            }
        },
        order: [],
        columnDefs: [
            { orderable: false, targets: [0, 2] }
        ]
    });
});

/**
 * Konfirmasi hapus dengan SweetAlert
 * Sesuai modul hal.121: tampilkan nama data yang akan dihapus
 * "Data yang dihapus {nama} tidak dapat dikembalikan!"
 */
function konfirmasiHapus(id, nama) {
    Swal.fire({
        title: 'Konfirmasi Hapus Data?',
        html: 'Data yang dihapus <strong>' + nama + '</strong> tidak dapat dikembalikan!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e74c3c',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, dihapus',
        cancelButtonText: 'Batal'
    }).then(function (result) {
        if (result.isConfirmed) {
            document.getElementById('form-hapus-' + id).submit();
        }
    });
}

{{-- SweetAlert sukses dari session Laravel --}}
@if(session('success'))
    $(document).ready(function () {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            confirmButtonColor: '#3498db',
            confirmButtonText: 'OK'
        });
    });
@endif
</script>
@endpush
