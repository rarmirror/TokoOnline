{{-- File: resources/views/backend/v_kategori/create.blade.php --}}
{{-- Sesuai modul Minggu Ke-9 hal.119-120 --}}
@extends('backend.layouts.app')

@section('content')

{{-- Breadcrumb --}}
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
        <li class="breadcrumb-item"><a href="{{ route('kategori.index') }}">{{ $judul }}</a></li>
        <li class="breadcrumb-item active">Tambah</li>
    </ol>
</nav>

<div class="container-fluid px-0">
    <div class="row">
        <div class="col-12">
            <div class="card-bsi">

                {{--
                    Form tambah kategori
                    Sesuai modul hal.119:
                    - action: route('backend.kategori.store')  → di modul
                    - Kita pakai: route('kategori.store')      → sesuai struktur kita
                    - method: POST
                    - @csrf wajib ada
                --}}
                <form class="form-horizontal"
                      action="{{ route('kategori.store') }}"
                      method="POST">
                    @csrf

                    <div class="card-header">{{ $judul }}</div>
                    <div class="card-body">

                        {{-- Field: Nama Kategori --}}
                        <div class="form-group">
                            <label style="font-size:13px; font-weight:600;">Nama Kategori</label>

                            {{--
                                @error('nama_kategori') is-invalid @enderror
                                → otomatis tambah class is-invalid jika ada error validasi
                                value="{{ old('nama_kategori') }}"
                                → isi ulang value jika form dikembalikan setelah error
                            --}}
                            <input type="text"
                                   name="nama_kategori"
                                   value="{{ old('nama_kategori') }}"
                                   class="form-control @error('nama_kategori') is-invalid @enderror"
                                   placeholder="Masukkan Nama Kategori"
                                   style="font-size:13px;">

                            {{-- Tampilkan pesan error validasi --}}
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
                                Simpan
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
