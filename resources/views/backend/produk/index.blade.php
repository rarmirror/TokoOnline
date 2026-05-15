{{-- File: resources/views/backend/produk/index.blade.php --}}
@extends('backend.layouts.app')

@section('content')

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
        <li class="breadcrumb-item active">Data Produk</li>
    </ol>
</nav>

<div class="mb-3">
    <a href="{{ route('produk.create') }}" class="btn btn-primary btn-sm" style="border-radius:6px;font-size:13px;">
        <i class="fa-solid fa-plus"></i> Tambah
    </a>
</div>

<div class="card-bsi">
    <div class="card-header">Data Produk</div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="tabelProduk" class="table table-bordered table-hover" style="width:100%">
                <thead class="thead-light">
                    <tr>
                        <th width="5%">No</th>
                        <th width="8%">Foto</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produks as $i => $produk)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>
                            @if($produk->foto && file_exists(public_path('image/produk/'.$produk->foto)))
                                <img src="{{ asset('image/produk/'.$produk->foto) }}" class="tbl-foto" alt="">
                            @else
                                <div class="tbl-inisial" style="background:#27ae60;">
                                    {{ strtoupper(substr($produk->nama_produk, 0, 1)) }}
                                </div>
                            @endif
                        </td>
                        <td>{{ $produk->nama_produk }}</td>
                        <td><span class="badge badge-secondary" style="font-size:11px;">{{ $produk->kategori }}</span></td>
                        <td>{{ $produk->harga_format }}</td>
                        <td>{{ $produk->stok }}</td>
                        <td>
                            <a href="{{ route('produk.edit', $produk->id) }}"
                               class="btn btn-warning btn-sm" style="border-radius:5px;font-size:12px;">
                                <i class="fa-solid fa-pen-to-square"></i> Ubah
                            </a>
                            <button onclick="konfirmasiHapusProduk({{ $produk->id }}, '{{ $produk->nama_produk }}')"
                                    class="btn btn-danger btn-sm ml-1" style="border-radius:5px;font-size:12px;">
                                <i class="fa-solid fa-trash"></i> Hapus
                            </button>
                            <form id="form-hapus-{{ $produk->id }}"
                                  action="{{ route('produk.destroy', $produk->id) }}"
                                  method="POST" style="display:none;">
                                @csrf
                                @method('DELETE')
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted" style="padding:30px;">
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
$(document).ready(function() {
    $('#tabelProduk').DataTable({
        language: {
            search: 'Search:', lengthMenu: 'Show _MENU_ entries',
            info: 'Showing _START_ to _END_ of _TOTAL_ entries',
            paginate: { previous: 'Previous', next: 'Next' }
        },
        order: [],
        columnDefs: [{ orderable: false, targets: [0, 1, 6] }]
    });
});

function konfirmasiHapusProduk(id, nama) {
    Swal.fire({
        title: 'Konfirmasi Hapus',
        html: 'Hapus produk <strong>' + nama + '</strong>?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e74c3c',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then(function(result) {
        if (result.isConfirmed) {
            document.getElementById('form-hapus-' + id).submit();
        }
    });
}

@if(session('success'))
Swal.fire({
    icon: 'success', title: 'Berhasil!',
    html: '{!! addslashes(session('success')) !!}',
    confirmButtonColor: '#3498db', confirmButtonText: 'OK'
});
@endif
</script>
@endpush