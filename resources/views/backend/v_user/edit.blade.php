{{-- File: resources/views/backend/v_user/edit.blade.php --}}
{{-- PERBAIKAN: pakai $edit bukan $user (konsisten dengan controller) --}}
@extends('backend.layouts.app')

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
        <li class="breadcrumb-item"><a href="{{ route('user.index') }}">User</a></li>
        <li class="breadcrumb-item active">Ubah</li>
    </ol>
</nav>

<div class="container-fluid px-0">
    <div class="row">
        <div class="col-12">
            <div class="card-bsi">
                <form action="{{ route('user.update', $edit->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card-header">{{ $judul }}</div>
                    <div class="card-body">
                        <div class="row">

                            {{-- KIRI: Foto --}}
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Foto</label>
                                    @if($edit->foto && file_exists(public_path('storage/img-user/'.$edit->foto)))
                                        <img src="{{ asset('storage/img-user/'.$edit->foto) }}"
                                             class="foto-preview"
                                             style="max-width:100%;margin-bottom:8px;border-radius:6px;">
                                    @else
                                        <img class="foto-preview" style="display:none;max-width:100%;margin-bottom:8px;border-radius:6px;">
                                    @endif
                                    <p></p>
                                    <input type="file" name="foto"
                                           class="form-control @error('foto') is-invalid @enderror"
                                           style="font-size:13px;" onchange="previewFoto()">
                                    @error('foto')
                                        <div class="invalid-feedback alert-danger">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted" style="font-size:11px;">Kosongkan jika tidak ingin ganti foto.</small>
                                </div>
                            </div>

                            {{-- KANAN: Fields --}}
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label>Hak Ases</label>
                                    <select name="role" class="form-control" style="font-size:13px;">
                                        <option value="1" {{ old('role', $edit->role) == '1' ? 'selected' : '' }}>Super Admin</option>
                                        <option value="0" {{ old('role', $edit->role) == '0' ? 'selected' : '' }}>Admin</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Status</label>
                                    <select name="status" class="form-control" style="font-size:13px;">
                                        <option value="1" {{ old('status', $edit->status) == '1' ? 'selected' : '' }}>Aktif</option>
                                        <option value="0" {{ old('status', $edit->status) == '0' ? 'selected' : '' }}>Non Aktif</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Nama</label>
                                    <input type="text" name="nama" value="{{ old('nama', $edit->nama) }}"
                                           class="form-control @error('nama') is-invalid @enderror" style="font-size:13px;">
                                    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" name="email" value="{{ old('email', $edit->email) }}"
                                           class="form-control @error('email') is-invalid @enderror" style="font-size:13px;">
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <label>HP</label>
                                    <input type="text" name="hp" value="{{ old('hp', $edit->hp) }}"
                                           class="form-control @error('hp') is-invalid @enderror" style="font-size:13px;">
                                    @error('hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="border-top">
                        <div class="card-body">
                            <button type="submit" class="btn btn-primary btn-sm" style="border-radius:6px;">Perbaharui</button>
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
