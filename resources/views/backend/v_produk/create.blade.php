{{-- File: resources/views/backend/v_produk/create.blade.php --}}
{{-- Sesuai modul Minggu Ke-11 hal.142-148 --}}
{{-- Update: previewFoto() + CKEditor pada field Detail --}}
@extends('backend.layouts.app')

@section('content')

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
        <li class="breadcrumb-item"><a href="{{ route('produk.index') }}">Data Produk</a></li>
        <li class="breadcrumb-item active">Tambah</li>
    </ol>
</nav>

<div class="container-fluid px-0">
    <div class="row">
        <div class="col-12">
            <div class="card-bsi">
                <form class="form-horizontal"
                      action="{{ route('produk.store') }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf

                    <div class="card-header">{{ $judul }}</div>
                    <div class="card-body">
                        <div class="row">

                            {{-- KOLOM KIRI: Foto + Preview --}}
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label style="font-size:13px;font-weight:600;">Foto</label>

                                    {{--
                                        Preview gambar sesuai modul hal.142-143
                                        Tag <img class="foto-preview"> → ditampilkan saat file dipilih
                                        onchange="previewFoto()" → fungsi JS di app.blade.php
                                    --}}
                                    <img class="foto-preview"
                                         style="display:none;max-width:100%;margin-bottom:8px;border-radius:6px;">

                                    <input type="file"
                                           name="foto"
                                           class="form-control @error('foto') is-invalid @enderror"
                                           style="font-size:13px;"
                                           onchange="previewFoto()">

                                    @error('foto')
                                        <div class="invalid-feedback alert-danger" style="font-size:12px;">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                    <small class="text-muted" style="font-size:11px;">
                                        Format: jpeg, jpg, png, gif. Maks 1024 KB.
                                    </small>
                                </div>
                            </div>

                            {{-- KOLOM KANAN: Field produk --}}
                            <div class="col-md-8">

                                {{-- Kategori --}}
                                <div class="form-group">
                                    <label style="font-size:13px;font-weight:600;">Kategori</label>
                                    <select class="form-control @error('kategori_id') is-invalid @enderror"
                                            name="kategori_id"
                                            style="font-size:13px;">
                                        <option value="" selected>--Pilih Kategori--</option>
                                        @foreach ($kategori as $k)
                                            <option value="{{ $k->id }}"
                                                    {{ old('kategori_id') == $k->id ? 'selected' : '' }}>
                                                {{ $k->nama_kategori }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('kategori_id')
                                        <span class="invalid-feedback alert-danger" role="alert" style="font-size:12px;">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                {{-- Nama Produk --}}
                                <div class="form-group">
                                    <label style="font-size:13px;font-weight:600;">Nama Produk</label>
                                    <input type="text"
                                           name="nama_produk"
                                           value="{{ old('nama_produk') }}"
                                           class="form-control @error('nama_produk') is-invalid @enderror"
                                           placeholder="Masukkan Nama Prod"
                                           style="font-size:13px;">
                                    @error('nama_produk')
                                        <span class="invalid-feedback alert-danger" role="alert" style="font-size:12px;">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                {{--
                                    Detail dengan CKEditor
                                    Sesuai modul hal.145-148: tambahkan id="ckeditor"
                                    CKEditor diinisialisasi di app.blade.php
                                --}}
                                <div class="form-group">
                                    <label style="font-size:13px;font-weight:600;">Detail</label><br>
                                    <textarea name="detail"
                                              class="form-control @error('detail') is-invalid @enderror"
                                              id="ckeditor"
                                              style="font-size:13px;">{{ old('detail') }}</textarea>
                                    @error('detail')
                                        <span class="invalid-feedback alert-danger" role="alert" style="font-size:12px;">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                {{-- Harga --}}
                                <div class="form-group">
                                    <label style="font-size:13px;font-weight:600;">Harga</label>
                                    <input type="text"
                                           onkeypress="return hanyaAngka(event)"
                                           name="harga"
                                           value="{{ old('harga') }}"
                                           class="form-control @error('harga') is-invalid @enderror"
                                           placeholder="Masukkan Harga Produk"
                                           style="font-size:13px;">
                                    @error('harga')
                                        <span class="invalid-feedback alert-danger" role="alert" style="font-size:12px;">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                {{-- Berat --}}
                                <div class="form-group">
                                    <label style="font-size:13px;font-weight:600;">Berat</label>
                                    <input type="text"
                                           onkeypress="return hanyaAngka(event)"
                                           name="berat"
                                           value="{{ old('berat') }}"
                                           class="form-control @error('berat') is-invalid @enderror"
                                           placeholder="Masukkan Berat Produk"
                                           style="font-size:13px;">
                                    @error('berat')
                                        <span class="invalid-feedback alert-danger" role="alert" style="font-size:12px;">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                {{-- Stok --}}
                                <div class="form-group">
                                    <label style="font-size:13px;font-weight:600;">Stok</label>
                                    <input type="text"
                                           onkeypress="return hanyaAngka(event)"
                                           name="stok"
                                           value="{{ old('stok') }}"
                                           class="form-control @error('stok') is-invalid @enderror"
                                           placeholder="Masukkan Stok Produk"
                                           style="font-size:13px;">
                                    @error('stok')
                                        <span class="invalid-feedback alert-danger" role="alert" style="font-size:12px;">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="border-top">
                        <div class="card-body">
                            <button type="submit" class="btn btn-primary btn-sm" style="border-radius:6px;">
                                Simpan
                            </button>
                            <a href="{{ route('produk.index') }}">
                                <button type="button" class="btn btn-secondary btn-sm ml-2" style="border-radius:6px;">
                                    Kembali
                                </button>
                            </a>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

@endsection
