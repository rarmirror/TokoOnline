{{-- File: resources/views/backend/v_produk/edit.blade.php --}}
{{-- Sesuai modul Minggu Ke-11 hal.158-161 --}}
@extends('backend.layouts.app')

@section('content')

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
        <li class="breadcrumb-item"><a href="{{ route('produk.index') }}">Data Produk</a></li>
        <li class="breadcrumb-item active">Ubah</li>
    </ol>
</nav>

<div class="container-fluid px-0">
    <div class="row">
        <div class="col-12">
            <div class="card-bsi">
                <form action="{{ route('produk.update', $edit->id) }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @method('PUT')
                    @csrf

                    <div class="card-header">{{ $judul }}</div>
                    <div class="card-body">
                        <div class="row">

                            {{-- KOLOM KIRI: Foto --}}
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label style="font-size:13px;font-weight:600;">Foto</label>

                                    {{-- Tampilkan foto yang sudah ada sesuai modul hal.159 --}}
                                    @if ($edit->foto && file_exists(public_path('storage/img-produk/'.$edit->foto)))
                                        <img src="{{ asset('storage/img-produk/'.$edit->foto) }}"
                                             class="foto-preview"
                                             style="max-width:100%;margin-bottom:8px;border-radius:6px;">
                                        <p></p>
                                    @else
                                        <img class="foto-preview"
                                             style="display:none;max-width:100%;margin-bottom:8px;border-radius:6px;">
                                        <p></p>
                                    @endif

                                    {{-- Input file foto baru --}}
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
                                        Kosongkan jika tidak ingin ganti foto.
                                    </small>
                                </div>
                            </div>

                            {{-- KOLOM KANAN --}}
                            <div class="col-md-8">

                                {{-- Status sesuai modul hal.159 --}}
                                <div class="form-group">
                                    <label style="font-size:13px;font-weight:600;">Status</label>
                                    <select name="status"
                                            class="form-control @error('status') is-invalid @enderror"
                                            style="font-size:13px;">
                                        <option value="" {{ old('status', $edit->status) == '' ? 'selected' : '' }}>
                                            - Pilih Status -
                                        </option>
                                        <option value="1" {{ old('status', $edit->status) == '1' ? 'selected' : '' }}>
                                            Publis
                                        </option>
                                        <option value="0" {{ old('status', $edit->status) == '0' ? 'selected' : '' }}>
                                            Blok
                                        </option>
                                    </select>
                                    @error('status')
                                        <span class="invalid-feedback alert-danger" role="alert" style="font-size:12px;">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                {{-- Kategori --}}
                                <div class="form-group">
                                    <label style="font-size:13px;font-weight:600;">Kategori</label>
                                    <select name="kategori_id"
                                            class="form-control @error('kategori_id') is-invalid @enderror"
                                            style="font-size:13px;">
                                        <option value="" selected>- Pilih Kategori -</option>
                                        @foreach ($kategori as $row)
                                            <option value="{{ $row->id }}"
                                                    {{ old('kategori_id', $edit->kategori_id) == $row->id ? 'selected' : '' }}>
                                                {{ $row->nama_kategori }}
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
                                           value="{{ old('nama_produk', $edit->nama_produk) }}"
                                           class="form-control @error('nama_produk') is-invalid @enderror"
                                           placeholder="Masukkan Nama Produk"
                                           style="font-size:13px;">
                                    @error('nama_produk')
                                        <span class="invalid-feedback alert-danger" role="alert" style="font-size:12px;">
                                            {{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                {{-- Detail dengan CKEditor sesuai modul hal.160 --}}
                                <div class="form-group">
                                    <label style="font-size:13px;font-weight:600;">Detail</label><br>
                                    <textarea name="detail"
                                              class="form-control @error('detail') is-invalid @enderror"
                                              id="ckeditor"
                                              style="font-size:13px;">{{ old('detail', $edit->detail) }}</textarea>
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
                                           value="{{ old('harga', $edit->harga) }}"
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
                                           value="{{ old('berat', $edit->berat) }}"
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
                                           value="{{ old('stok', $edit->stok) }}"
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
                                Perbaharui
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
