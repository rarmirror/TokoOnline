{{-- File: resources/views/backend/v_produk/show.blade.php --}}
{{-- Sesuai modul Minggu Ke-11 hal.151-154 --}}
{{-- Halaman Detail Produk: foto utama + foto tambahan (bisa tambah/hapus) --}}
@extends('backend.layouts.app')

@section('content')

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
        <li class="breadcrumb-item"><a href="{{ route('produk.index') }}">Data Produk</a></li>
        <li class="breadcrumb-item active">Detail</li>
    </ol>
</nav>

<div class="container-fluid px-0">
    <div class="row">
        <div class="col-12">
            <div class="card-bsi">
                <div class="card-header">{{ $judul }}</div>
                <div class="card-body">
                    <div class="row">

                        {{-- KOLOM KIRI: Detail produk + Foto Utama --}}
                        <div class="col-md-6">

                            {{-- Kategori (disabled = read only) --}}
                            <div class="form-group">
                                <label style="font-size:13px;font-weight:600;">Kategori</label>
                                <select name="kategori_id"
                                        class="form-control"
                                        style="font-size:13px;"
                                        disabled>
                                    <option value="" selected>- Pilih Kategori -</option>
                                    @foreach ($kategori as $row)
                                        <option value="{{ $row->id }}"
                                                {{ $show->kategori_id == $row->id ? 'selected' : '' }}>
                                            {{ $row->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Nama Produk (disabled) --}}
                            <div class="form-group">
                                <label style="font-size:13px;font-weight:600;">Nama Produk</label>
                                <input type="text"
                                       name="nama_produk"
                                       value="{{ $show->nama_produk }}"
                                       class="form-control"
                                       style="font-size:13px;"
                                       disabled>
                            </div>

                            {{--
                                Detail dengan CKEditor (disabled/readonly)
                                Sesuai modul hal.151: id="ckeditor" + disabled
                                Konten HTML dari CKEditor ditampilkan sebagaimana adanya
                            --}}
                            <div class="form-group">
                                <label style="font-size:13px;font-weight:600;">Detail</label>
                                <div class="border rounded p-3" style="font-size:13px;background:#f8f9fa;min-height:100px;">
                                    {!! $show->detail !!}
                                </div>
                            </div>

                            {{-- Foto Utama sesuai modul hal.152 --}}
                            <div class="form-group">
                                <label style="font-size:13px;font-weight:600;">Foto Utama</label><br>
                                @if($show->foto && file_exists(public_path('storage/img-produk/'.$show->foto)))
                                    <img src="{{ asset('storage/img-produk/'.$show->foto) }}"
                                         class="foto-preview"
                                         style="max-width:100%;border-radius:6px;margin-top:6px;">
                                @else
                                    <div class="text-muted" style="font-size:12px;">Foto tidak tersedia</div>
                                @endif
                            </div>

                        </div>

                        {{-- KOLOM KANAN: Foto Tambahan --}}
                        <div class="col-md-6">
                            <label style="font-size:13px;font-weight:600;">Foto Tambahan</label>

                            @if(session('success'))
                                <div class="alert alert-success" style="font-size:13px;border-radius:6px;">
                                    {{ session('success') }}
                                </div>
                            @endif

                            {{--
                                Container foto tambahan
                                Sesuai modul hal.152: id="foto-container"
                                Foto tambahan dari tabel foto_produk ditampilkan di sini
                            --}}
                            <div id="foto-container">
                                <div class="row">
                                    {{-- Loop foto tambahan sesuai modul hal.152 --}}
                                    @forelse($show->fotoProduk as $gambar)
                                        <div class="col-md-8 mb-2">
                                            @if(file_exists(public_path('storage/img-produk/'.$gambar->foto)))
                                                <img src="{{ asset('storage/img-produk/'.$gambar->foto) }}"
                                                     style="width:100%;border-radius:6px;border:1px solid #dee2e6;">
                                            @else
                                                <div class="bg-light border rounded p-3 text-center text-muted"
                                                     style="font-size:12px;">
                                                    File tidak ditemukan
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-md-4 mb-2 d-flex align-items-start">
                                            {{-- Tombol hapus foto tambahan sesuai modul hal.152 --}}
                                            <form action="{{ route('foto_produk.destroy', $gambar->id) }}"
                                                  method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="btn btn-danger btn-sm"
                                                        style="border-radius:5px;font-size:12px;"
                                                        onclick="return confirm('Hapus foto ini?')">
                                                    <i class="fa-solid fa-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    @empty
                                        <div class="col-12">
                                            <p class="text-muted" style="font-size:12px;">
                                                Belum ada foto tambahan.
                                            </p>
                                        </div>
                                    @endforelse
                                </div>
                                <br>
                            </div>

                            {{--
                                Tombol Tambah Foto sesuai modul hal.152
                                Klik → muncul form upload foto baru
                            --}}
                            <button type="button"
                                    class="btn btn-primary btn-sm add-foto mt-2"
                                    style="border-radius:6px;font-size:13px;">
                                <i class="fa-solid fa-plus"></i> Tambah Foto
                            </button>

                        </div>
                    </div>
                </div>

                <div class="border-top">
                    <div class="card-body">
                        <a href="{{ route('produk.index') }}">
                            <button type="button" class="btn btn-secondary btn-sm" style="border-radius:6px;">
                                Kembali
                            </button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

{{--
    Script untuk menambah form upload foto tambahan
    Sesuai modul hal.152-153: addEventListener pada tombol .add-foto
--}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const fotoContainer  = document.getElementById('foto-container');
        const addFotoButton  = document.querySelector('.add-foto');

        addFotoButton.addEventListener('click', function () {
            const fotoRow = document.createElement('div');
            fotoRow.classList.add('form-group', 'row', 'mt-2');

            // Form upload foto tambahan
            // action: route('foto_produk.store')
            // input: produk_id (hidden) + foto_produk[] (file)
            fotoRow.innerHTML = `
                <form action="{{ route('foto_produk.store') }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    <div class="col-md-12">
                        <input type="hidden" name="produk_id" value="{{ $show->id }}">
                        <input type="file"
                               name="foto_produk[]"
                               class="form-control"
                               style="font-size:13px;margin-bottom:6px;">
                        <button type="submit"
                                class="btn btn-success btn-sm"
                                style="border-radius:5px;font-size:12px;">
                            <i class="fa-solid fa-save"></i> Simpan
                        </button>
                    </div>
                </form>
            `;

            fotoContainer.appendChild(fotoRow);
        });
    });
</script>
