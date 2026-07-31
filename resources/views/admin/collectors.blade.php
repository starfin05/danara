@extends('layouts.admin')

@section('title','Kelola Collector')

@section('content')

<div class="page-title">

    <div>

        <h1>Kelola Collector</h1>

        <p>Daftar collector yang bertugas melakukan penagihan.</p>

    </div>

    <a href="{{ route('admin.collectors.create') }}" class="btn-primary">

        <i class="fa-solid fa-plus"></i>

        Tambah Collector

    </a>

</div>

<div class="table-card">

    <table class="admin-table">

        <thead>

            <tr>

                <th>Nama</th>
                <th>No HP</th>
                <th>Wilayah</th>
                <th>Status</th>
                <th>Aksi</th>

            </tr>

        </thead>

        <tbody>

@forelse($collectors as $collector)

<tr>

    <td>{{ $collector->name }}</td>

    <td>{{ $collector->phone }}</td>

    <td>{{ $collector->area }}</td>

    <td>

        @if($collector->status == 'aktif')

            <span class="badge-success">

                Aktif

            </span>

        @else

            <span class="badge-danger">

                Nonaktif

            </span>

        @endif

    </td>

    <td class="action-column">

      <a
        href="{{ route('admin.collectors.edit', $collector->id) }}"
        class="btn-edit">

        <i class="fa-solid fa-pen"></i>

        Edit

      </a>

    </td>

</tr>

@empty

<tr>

    <td colspan="5" class="text-center">

        Belum ada data collector.

    </td>

</tr>

@endforelse

</tbody>
    </table>

</div>

@endsection