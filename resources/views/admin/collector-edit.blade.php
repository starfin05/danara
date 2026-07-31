@extends('layouts.admin')

@section('title','Edit Collector')

@section('content')

<div class="page-title">

    <h1>Edit Collector</h1>

    <p>Perbarui data collector.</p>

</div>

<form
    action="{{ route('admin.collectors.update',$collector->id) }}"
    method="POST"
    class="form-card">

    @csrf
    @method('PUT')

    <div class="form-grid">

        <div class="form-group">

            <label>Nama Collector</label>

            <input
                type="text"
                name="name"
                value="{{ old('name',$collector->name) }}"
                required>

        </div>

        <div class="form-group">

            <label>Email</label>

            <input
                type="email"
                name="email"
                value="{{ old('email',$collector->email) }}"
                required>

        </div>

        <div class="form-group">

            <label>No HP</label>

            <input
                type="text"
                name="phone"
                value="{{ old('phone',$collector->phone) }}"
                required>

        </div>

        <div class="form-group">

            <label>Wilayah</label>

            <input
                type="text"
                name="area"
                value="{{ old('area',$collector->area) }}"
                required>

        </div>

        <div class="form-group full">

            <label>Alamat</label>

            <textarea
                name="address"
                rows="4"
                required>{{ old('address',$collector->address) }}</textarea>

        </div>

    </div>

    <div class="form-action">

        <a
            href="{{ route('admin.collectors') }}"
            class="btn-secondary">

            Batal

        </a>

        <button
            type="submit"
            class="btn-primary">

            Simpan Perubahan

        </button>

    </div>

</form>

@endsection