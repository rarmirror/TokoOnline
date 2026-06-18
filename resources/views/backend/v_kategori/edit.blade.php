{{-- File: resources/views/backend/v_kategori/edit.blade.php --}}
{{-- Sesuai modul Minggu Ke-9 hal.121-124 --}}
@extends('backend.layouts.app')

@section('content')

{{-- Breadcrumb --}}
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
        <li class="breadcrumb-item"><a href="{{ route('kategori.index') }}">{{ $judul }}</a></li>
        <li class="breadcrumb-item active">Ubah</li>
    </ol>
</nav>

<div class="container-fluid px-0">
    <div class="row">
        <div class="col-12">
            <div class="card-bsi">

                {{--
                    Form edit kategori
                    Sesuai modul hal.122:
                    - action: route('backend.kategori.update', $edit->id)
                    - method: POST + @method('put') karena HTML tidak support PUT
                    - @csrf wajib ada
                    - $edit → data kategori yang dikirim dari controller (edit())
                --}}
                <form action="{{ route('kategori.update', $edit->id) }}"
                      method="POST">
                    @method('put')
                    @csrf

                    <div class="card-header">{{ $judul }}</div>
                    <div class="card-body">

                        {{-- Field: Nama Kategori --}}
                        <div class="form-group">
                            <label style="font-size:13px; font-weight:600;">Nama Kategori</label>

                            {{--
                                old('nama_kategori', $edit->nama_kategori)
                                → Jika ada error validasi: tampilkan input lama (old)
                                → Jika tidak ada error: tampilkan data dari database ($edit->nama_kategori)
                            --}}
                            <input type="text"
                                   name="nama_kategori"
                                   value="{{ old('nama_kategori', $edit->nama_kategori) }}"
                                   class="form-control @error('nama_kategori') is-invalid @enderror"
                                   placeholder="Masukkan Nama Kategori"
                                   style="font-size:13px;">

                            {{--
                                Pesan error validasi
                                Sesuai modul: jika nama sudah dipakai tampil pesan
                                "The nama kategori has already been taken"
                            --}}
                            @error('nama_kategori')
                                <span class="invalid-feedback" role="alert">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>

                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="border-top">
                        <div class="card-body">
                            <button type="submit"
                                    class="btn btn-primary btn-sm"
                                    style="border-radius:6px;">
                                Perbaharui
                            </button>
                            <a href="{{ route('kategori.index') }}">
                                <button type="button"
                                        class="btn btn-secondary btn-sm ml-2"
                                        style="border-radius:6px;">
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
