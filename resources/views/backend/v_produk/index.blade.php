{{-- File: resources/views/backend/v_produk/index.blade.php --}}
{{-- Sesuai modul Minggu Ke-11 hal.153-154 --}}
{{-- Update: tambah tombol "+Gambar" yang mengarah ke show() --}}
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

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
        <li class="breadcrumb-item active">{{ $judul }}</li>
    </ol>
</nav>

<div class="mb-3">
    <a href="{{ route('produk.create') }}"
       class="btn btn-primary btn-sm"
       style="border-radius:6px; font-size:13px;">
        <i class="fa-solid fa-plus"></i> Tambah
    </a>
</div>

<div class="card-bsi">
    <div class="card-header">{{ $judul }}</div>
    <div class="card-body">
        <div class="table-responsive">

            <table id="zero_config" class="table table-striped table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="8%">Foto</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($index as $row)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        {{-- Kolom Foto Thumbnail --}}
                        <td style="text-align:center;">
                            @if($row->foto && file_exists(public_path('storage/img-produk/thumb_sm_'.$row->foto)))
                                <img src="{{ asset('storage/img-produk/thumb_sm_'.$row->foto) }}"
                                     alt="{{ $row->nama_produk }}"
                                     style="width:60px;height:66px;object-fit:cover;border-radius:5px;border:1px solid #dee2e6;">
                            @elseif($row->foto && file_exists(public_path('storage/img-produk/'.$row->foto)))
                                <img src="{{ asset('storage/img-produk/'.$row->foto) }}"
                                     alt="{{ $row->nama_produk }}"
                                     style="width:60px;height:66px;object-fit:cover;border-radius:5px;border:1px solid #dee2e6;">
                            @else
                                <div style="width:60px;height:66px;background:#f0f0f0;border-radius:5px;border:1px solid #dee2e6;display:flex;align-items:center;justify-content:center;margin:auto;">
                                    <i class="fa-solid fa-image" style="color:#bbb;font-size:18px;"></i>
                                </div>
                            @endif
                        </td>

                        {{-- Join ke kategori sesuai modul hal.134 --}}
                        <td>{{ $row->kategori->nama_kategori ?? '-' }}</td>

                        {{-- Badge status sesuai modul hal.154 --}}
                        <td>
                            @if ($row->status == 1)
                                <span class="badge badge-success" style="font-size:11px;">Publis</span>
                            @elseif ($row->status == 0)
                                <span class="badge badge-secondary" style="font-size:11px;">Blok</span>
                            @endif
                        </td>

                        <td>{{ $row->nama_produk }}</td>
                        <td>Rp. {{ number_format($row->harga, 0, ',', '.') }}</td>
                        <td>{{ $row->stok }}</td>

                        <td>
                            {{-- Tombol Ubah --}}
                            <a href="{{ route('produk.edit', $row->id) }}" title="Ubah Data">
                                <button type="button"
                                        class="btn btn-success btn-sm"
                                        style="border-radius:5px;font-size:12px;">
                                    <i class="fa-solid fa-pen-to-square"></i> Ubah
                                </button>
                            </a>

                            {{--
                                Tombol +Gambar sesuai modul hal.153-154
                                Mengarah ke show() untuk halaman detail + foto tambahan
                            --}}
                            <a href="{{ route('produk.show', $row->id) }}" title="Tambah Gambar">
                                <button type="button"
                                        class="btn btn-warning btn-sm ml-1"
                                        style="border-radius:5px;font-size:12px;">
                                    <i class="fa-solid fa-plus"></i> Gambar
                                </button>
                            </a>

                            {{-- Tombol Hapus --}}
                            <button type="button"
                                    class="btn btn-danger btn-sm ml-1"
                                    style="border-radius:5px;font-size:12px;"
                                    onclick="konfirmasiHapus({{ $row->id }}, '{{ $row->nama_produk }}')">
                                <i class="fa-solid fa-trash"></i> Hapus
                            </button>

                            <form id="form-hapus-{{ $row->id }}"
                                  method="POST"
                                  action="{{ route('produk.destroy', $row->id) }}"
                                  style="display:inline-block;">
                                @method('DELETE')
                                @csrf
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted" style="padding:30px;">
                            <i class="fa-solid fa-inbox" style="font-size:22px;display:block;margin-bottom:8px;"></i>
                            Belum ada data produk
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
    $('#zero_config').DataTable({
        language: {
            search:     'Search:',
            lengthMenu: 'Show _MENU_ entries',
            info:       'Showing _START_ to _END_ of _TOTAL_ entries',
            paginate:   { previous: 'Previous', next: 'Next' }
        },
        order: [],
        columnDefs: [{ orderable: false, targets: [0, 1, 7] }]
    });
});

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

</script>

@if(session('success'))
<script>
    $(document).ready(function () {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session("success") }}',
            confirmButtonColor: '#3498db',
            confirmButtonText: 'OK'
        });
    });
</script>
@endif

@endpush