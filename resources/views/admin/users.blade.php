@extends('layouts.admin')

@section('title','Kelola Nasabah')

@section('content')

<div class="page-title">

    <h1>Kelola Nasabah</h1>

    <p>Daftar seluruh nasabah yang telah terdaftar pada sistem DANARA.</p>

</div>

<div class="table-card">

    <table class="admin-table">

        <thead>

            <tr>

                <th>Nama</th>

                <th>Email</th>

                <th>No HP</th>

                <th>Role</th>

                <th>Bergabung</th>

                <th width="120">Aksi</th>

            </tr>

        </thead>

        <tbody>

            @forelse($users as $user)

            <tr>

                <td>{{ $user->name }}</td>

                <td>{{ $user->email }}</td>

                <td>{{ $user->phone ?? '-' }}</td>

                <td>

                    <span class="badge badge-success">

                        {{ ucfirst($user->role) }}

                    </span>

                </td>

                <td>{{ $user->created_at->format('d M Y') }}</td>

                <td>

                    <a href="{{ route('admin.user.detail',$user->id) }}"
                       class="btn-detail">

                        Detail

                    </a>

                </td>

            </tr>

            @empty

            <tr>

                <td colspan="6" style="text-align:center;padding:30px;">

                    Belum ada data nasabah.

                </td>

            </tr>

            @endforelse

        </tbody>

    </table>

</div>

<div style="margin-top:25px;">

    {{ $users->links() }}

</div>

@endsection