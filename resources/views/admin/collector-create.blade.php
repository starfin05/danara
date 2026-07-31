@extends('layouts.admin')

@section('title', 'Tambah Collector')

@section('content')

<div class="page-title">

    <h1>Tambah Collector</h1>

    <p>Tambahkan data collector baru ke sistem DANARA.</p>

</div>

<form action="{{ route('admin.collectors.store') }}" method="POST" class="form-card">

    @csrf

    <div class="form-grid">

        {{-- Nama --}}
        <div class="form-group">

            <label>
                Nama Collector <span class="required">*</span>
            </label>

            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                placeholder="Masukkan nama collector">

            @error('name')

                <small class="text-danger">

                    {{ $message }}

                </small>

            @enderror

        </div>

        {{-- Email --}}
        <div class="form-group">

            <label>
                Email <span class="required">*</span>
            </label>

            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="contoh@email.com">

            @error('email')

                <small class="text-danger">

                    {{ $message }}

                </small>

            @enderror

        </div>

        {{-- No HP --}}
        <div class="form-group">

            <label>
                Nomor HP <span class="required">*</span>
            </label>

            <input
                type="text"
                name="phone"
                value="{{ old('phone') }}"
                placeholder="08xxxxxxxxxx">

            @error('phone')

                <small class="text-danger">

                    {{ $message }}

                </small>

            @enderror

        </div>

        {{-- Wilayah --}}
        <div class="form-group">

            <label>
                Wilayah <span class="required">*</span>
            </label>

            <input
                type="text"
                name="area"
                value="{{ old('area') }}"
                placeholder="Contoh: Tangerang">

            @error('area')

                <small class="text-danger">

                    {{ $message }}

                </small>

            @enderror

        </div>

        {{-- Alamat --}}
        <div class="form-group full">

            <label>Alamat</label>

            <textarea
                name="address"
                rows="5"
                placeholder="Masukkan alamat collector...">{{ old('address') }}</textarea>

            @error('address')

                <small class="text-danger">

                    {{ $message }}

                </small>

            @enderror

        </div>

        {{-- Password --}}
        <div class="form-group">

            <label>
                Password <span class="required">*</span>
            </label>

            <input
                type="password"
                name="password"
                placeholder="Minimal 8 karakter">

            @error('password')

                <small class="text-danger">

                    {{ $message }}

                </small>

            @enderror

        </div>

        {{-- Konfirmasi Password --}}
        <div class="form-group">

            <label>
                Konfirmasi Password <span class="required">*</span>
            </label>

            <input
                type="password"
                name="password_confirmation"
                placeholder="Ulangi password">

            @error('password_confirmation')

                <small class="text-danger">

                    {{ $message }}

                </small>

            @enderror

        </div>

    </div>

    <div class="form-action">

        <a href="{{ route('admin.collectors') }}" class="btn-secondary">

            ← Batal

        </a>

        <button type="submit" class="btn-primary">

            <i class="fa-solid fa-floppy-disk"></i>

            Simpan Collector

        </button>

    </div>

</form>

@endsection