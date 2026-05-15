{{-- File: resources/views/backend/user/create.blade.php --}}
@extends('backend.layouts.app')

@section('content')

{{-- Breadcrumb --}}
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
        <li class="breadcrumb-item"><a href="{{ route('user.index') }}">User</a></li>
        <li class="breadcrumb-item active">Tambah User</li>
    </ol>
</nav>

<div class="card-bsi">
    <div class="card-header">Tambah User</div>
    <div class="card-body">

        {{--
            FORM TAMBAH USER
            - action  : route('user.store') → POST /backend/user → UserController@store
            - method  : POST
            - enctype : multipart/form-data → WAJIB jika ada upload file/foto
            - @csrf   : token keamanan Laravel
        --}}
        <form action="{{ route('user.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">

                {{-- KOLOM KIRI: Foto --}}
                <div class="col-md-4 mb-4">
                    <label>Foto</label>

                    {{-- Preview foto sebelum upload --}}
                    <div class="foto-preview-box" id="previewFoto"
                         onclick="document.getElementById('inputFoto').click()"
                         title="Klik untuk pilih foto">
                        <i class="fa-solid fa-user"></i>
                    </div>

                    {{-- Input file tersembunyi, dipicu oleh klik preview --}}
                    <input type="file"
                           name="foto"
                           id="inputFoto"
                           accept="image/jpg,image/jpeg,image/png,image/gif"
                           style="display:none;"
                           onchange="tampilkanPreview(this, 'previewFoto')">

                    {{-- Tombol Choose File --}}
                    <label for="inputFoto"
                           class="btn btn-light btn-sm"
                           style="border:1px solid #ced4da; border-radius:6px; font-size:12px; cursor:pointer;">
                        <i class="fa-solid fa-upload"></i> Choose File
                    </label>
                    <span id="namaFileFoto" style="font-size:12px; color:#6c757d; margin-left:6px;">
                        No file chosen
                    </span>

                    @error('foto')
                        <div class="text-danger" style="font-size:12px; margin-top:4px;">
                            <i class="fa-solid fa-circle-xmark"></i> {{ $message }}
                        </div>
                    @enderror

                    <p class="text-muted mt-2" style="font-size:11px;">
                        Format: JPG, JPEG, PNG, GIF. Maks 2MB.
                    </p>
                </div>

                {{-- KOLOM KANAN: Form Fields --}}
                <div class="col-md-8">

                    {{-- Hak Ases (Role) --}}
                    <div class="form-group">
                        <label for="role">Hak Ases</label>
                        <select name="role" id="role"
                                class="form-control {{ $errors->has('role') ? 'is-invalid' : '' }}"
                                style="font-size:13px;">
                            <option value="superadmin" {{ old('role')=='superadmin' ? 'selected' : '' }}>
                                Super Admin
                            </option>
                            <option value="admin" {{ old('role')=='admin' ? 'selected' : '' }}>
                                Admin
                            </option>
                            <option value="user" {{ old('role')=='user' ? 'selected' : '' }}>
                                User
                            </option>
                        </select>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Nama --}}
                    <div class="form-group">
                        <label for="nama">Nama</label>
                        <input type="text"
                               name="nama"
                               id="nama"
                               class="form-control {{ $errors->has('nama') ? 'is-invalid' : '' }}"
                               placeholder="Masukkan Nama"
                               value="{{ old('nama') }}"
                               style="font-size:13px;">
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email"
                               name="email"
                               id="email"
                               class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                               placeholder="Masukkan Email"
                               value="{{ old('email') }}"
                               style="font-size:13px;">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- HP --}}
                    <div class="form-group">
                        <label for="hp">HP</label>
                        <input type="text"
                               name="hp"
                               id="hp"
                               class="form-control {{ $errors->has('hp') ? 'is-invalid' : '' }}"
                               placeholder="Masukkan Nomor HP"
                               value="{{ old('hp') }}"
                               style="font-size:13px;">
                        @error('hp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password"
                               name="password"
                               id="password"
                               class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                               placeholder="Masukkan Password (min 6 karakter)"
                               style="font-size:13px;">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Konfirmasi Password --}}
                    {{--
                        name="password_confirmation" → WAJIB sama persis dengan ini
                        agar validasi 'confirmed' di controller berfungsi
                    --}}
                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi Password</label>
                        <input type="password"
                               name="password_confirmation"
                               id="password_confirmation"
                               class="form-control"
                               placeholder="Konfirmasi Password"
                               style="font-size:13px;">
                    </div>

                </div>
            </div>

            {{-- Tombol Aksi --}}
            <hr style="margin-top:10px;">
            <div class="d-flex" style="gap:8px;">
                <button type="submit" class="btn btn-primary btn-sm" style="border-radius:6px;">
                    <i class="fa-solid fa-save"></i> Submit
                </button>
                <a href="{{ route('user.index') }}" class="btn btn-secondary btn-sm" style="border-radius:6px;">
                    Kembali
                </a>
            </div>

        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    /**
     * Fungsi preview foto sebelum upload
     * Dipanggil saat user memilih file
     */
    function tampilkanPreview(input, previewId) {
        if (input.files && input.files[0]) {
            var file = input.files[0];
            var reader = new FileReader();

            reader.onload = function (e) {
                var box = document.getElementById(previewId);
                box.innerHTML = '<img src="' + e.target.result + '" style="width:100%;height:100%;object-fit:cover;border-radius:6px;">';
            };

            reader.readAsDataURL(file);

            // Update nama file
            document.getElementById('namaFileFoto').textContent = file.name;
        }
    }
</script>
@endpush