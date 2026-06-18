{{-- File: resources/views/backend/v_user/create.blade.php --}}
@extends('backend.layouts.app')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
        <li class="breadcrumb-item"><a href="{{ route('user.index') }}">User</a></li>
        <li class="breadcrumb-item active">Tambah</li>
    </ol>
</nav>

<div class="container-fluid px-0">
    <div class="row">
        <div class="col-12">
            <div class="card-bsi">
                <form action="{{ route('user.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card-header">{{ $judul }}</div>
                    <div class="card-body">
                        <div class="row">

                            {{-- KIRI: Foto --}}
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Foto</label>
                                    <img class="foto-preview" style="display:none;max-width:100%;margin-bottom:8px;border-radius:6px;">
                                    <input type="file" name="foto"
                                           class="form-control @error('foto') is-invalid @enderror"
                                           style="font-size:13px;" onchange="previewFoto()">
                                    @error('foto')
                                        <div class="invalid-feedback alert-danger">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted" style="font-size:11px;">Format: jpeg, jpg, png, gif. Maks 1024 KB.</small>
                                </div>
                            </div>

                            {{-- KANAN: Fields --}}
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label>Hak Ases</label>
                                    <select name="role" class="form-control @error('role') is-invalid @enderror" style="font-size:13px;">
                                        <option value="">-- Pilih Role --</option>
                                        <option value="1" {{ old('role')=='1' ? 'selected' : '' }}>Super Admin</option>
                                        <option value="0" {{ old('role')=='0' ? 'selected' : '' }}>Admin</option>
                                    </select>
                                    @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <label>Nama</label>
                                    <input type="text" name="nama" value="{{ old('nama') }}"
                                           class="form-control @error('nama') is-invalid @enderror"
                                           placeholder="Masukkan Nama" style="font-size:13px;">
                                    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" name="email" value="{{ old('email') }}"
                                           class="form-control @error('email') is-invalid @enderror"
                                           placeholder="Masukkan Email" style="font-size:13px;">
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <label>HP</label>
                                    <input type="text" name="hp" value="{{ old('hp') }}"
                                           class="form-control @error('hp') is-invalid @enderror"
                                           placeholder="Masukkan Nomor HP" style="font-size:13px;">
                                    @error('hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="password" name="password"
                                           class="form-control @error('password') is-invalid @enderror"
                                           placeholder="Masukkan Password" style="font-size:13px;">
                                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <label>Konfirmasi Password</label>
                                    <input type="password" name="password_confirmation"
                                           class="form-control" placeholder="Ulangi Password" style="font-size:13px;">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="border-top">
                        <div class="card-body">
                            <button type="submit" class="btn btn-primary btn-sm" style="border-radius:6px;">Simpan</button>
                            <a href="{{ route('user.index') }}">
                                <button type="button" class="btn btn-secondary btn-sm ml-2" style="border-radius:6px;">Kembali</button>
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
