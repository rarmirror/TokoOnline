{{-- File: resources/views/backend/produk/create.blade.php --}}
@extends('backend.layouts.app')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
        <li class="breadcrumb-item"><a href="{{ route('produk.index') }}">Data Produk</a></li>
        <li class="breadcrumb-item active">Tambah Produk</li>
    </ol>
</nav>

<div class="card-bsi">
    <div class="card-header">Tambah Produk</div>
    <div class="card-body">
        <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label>Foto Produk</label>
                    <div class="foto-preview-box" id="previewFoto" onclick="document.getElementById('inputFoto').click()">
                        <i class="fa-solid fa-image"></i>
                    </div>
                    <input type="file" name="foto" id="inputFoto" accept="image/*" style="display:none"
                           onchange="tampilkanPreview(this,'previewFoto')">
                    <label for="inputFoto" class="btn btn-light btn-sm" style="border:1px solid #ced4da;border-radius:6px;font-size:12px;cursor:pointer;">
                        <i class="fa-solid fa-upload"></i> Choose File
                    </label>
                    <span id="namaFileFoto" style="font-size:12px;color:#6c757d;margin-left:6px;">No file chosen</span>
                </div>
                <div class="col-md-8">
                    <div class="form-group">
                        <label>Nama Produk</label>
                        <input type="text" name="nama_produk" class="form-control {{ $errors->has('nama_produk') ? 'is-invalid' : '' }}"
                               placeholder="Masukkan Nama Produk" value="{{ old('nama_produk') }}" style="font-size:13px;">
                        @error('nama_produk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori" class="form-control" style="font-size:13px;">
                            @foreach($kategoriList as $kat)
                                <option value="{{ $kat }}" {{ old('kategori')==$kat ? 'selected' : '' }}>{{ $kat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Harga (Rp)</label>
                                <input type="number" name="harga" class="form-control {{ $errors->has('harga') ? 'is-invalid' : '' }}"
                                       placeholder="0" value="{{ old('harga') }}" min="0" style="font-size:13px;">
                                @error('harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Stok</label>
                                <input type="number" name="stok" class="form-control {{ $errors->has('stok') ? 'is-invalid' : '' }}"
                                       placeholder="0" value="{{ old('stok') }}" min="0" style="font-size:13px;">
                                @error('stok')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3"
                                  placeholder="Deskripsi produk..." style="font-size:13px;">{{ old('deskripsi') }}</textarea>
                    </div>
                </div>
            </div>
            <hr>
            <div class="d-flex" style="gap:8px;">
                <button type="submit" class="btn btn-primary btn-sm" style="border-radius:6px;">
                    <i class="fa-solid fa-save"></i> Submit
                </button>
                <a href="{{ route('produk.index') }}" class="btn btn-secondary btn-sm" style="border-radius:6px;">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function tampilkanPreview(input, previewId) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById(previewId).innerHTML = '<img src="' + e.target.result + '" style="width:100%;height:100%;object-fit:cover;border-radius:6px;">';
        };
        reader.readAsDataURL(input.files[0]);
        document.getElementById('namaFileFoto').textContent = input.files[0].name;
    }
}
</script>
@endpush