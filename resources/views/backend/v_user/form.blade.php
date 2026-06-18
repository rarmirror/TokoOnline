{{-- File: resources/views/backend/v_user/form.blade.php --}}
{{-- Sesuai modul Minggu Ke-12 hal.168-169 --}}
{{-- Form filter laporan data user berdasarkan tanggal awal & akhir --}}
@extends('backend.layouts.app')

@section('content')

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Beranda</a></li>
        <li class="breadcrumb-item active">{{ $judul }}</li>
    </ol>
</nav>

<div class="row">
    <div class="col-12">
        <div class="card-bsi">

            {{--
                Form Laporan User
                action   : route('laporan.cetakuser') → POST
                target   : "_blank" → buka di tab/jendela baru (sesuai modul hal.168)
                method   : POST karena mengirim data filter
            --}}
            <form class="form-horizontal"
                  action="{{ route('laporan.cetakuser') }}"
                  method="POST"
                  target="_blank">
                @csrf

                <div class="card-body">
                    <h4 class="card-title" style="font-size:15px;font-weight:600;color:#2c3e50;">
                        {{ $judul }}
                    </h4>

                    {{-- Tanggal Awal --}}
                    <div class="form-group">
                        <label style="font-size:13px;font-weight:600;">Tanggal Awal</label>
                        <input type="date"
                               name="tanggal_awal"
                               value="{{ old('tanggal_awal') }}"
                               class="form-control @error('tanggal_awal') is-invalid @enderror"
                               style="font-size:13px;">
                        @error('tanggal_awal')
                            <span class="invalid-feedback alert-danger" role="alert">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    {{-- Tanggal Akhir --}}
                    <div class="form-group">
                        <label style="font-size:13px;font-weight:600;">Tanggal Akhir</label>
                        <input type="date"
                               name="tanggal_akhir"
                               value="{{ old('tanggal_akhir') }}"
                               class="form-control @error('tanggal_akhir') is-invalid @enderror"
                               style="font-size:13px;">
                        @error('tanggal_akhir')
                            <span class="invalid-feedback alert-danger" role="alert">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <br>

                    {{-- Tombol Cetak → buka tab baru --}}
                    <button type="submit"
                            class="btn btn-primary btn-sm"
                            style="border-radius:6px;">
                        Cetak
                    </button>

                </div>

            </form>
        </div>
    </div>
</div>

@endsection
