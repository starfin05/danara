@extends('layouts.collector')

@section('title','Detail Pinjaman')

@section('content')

<div class="collector-detail">

    <div class="page-header">

        <a href="{{ route('collector.customers') }}"
           class="back-btn">

            <i class="fa-solid fa-arrow-left"></i>

        </a>

        <div>

            <h1>{{ $loan->full_name }}</h1>

            <p>Detail Pinjaman Nasabah</p>

        </div>

    </div>

    <div class="detail-grid">

        <div class="detail-card">

            <h3>Informasi Nasabah</h3>

            <table>

                <tr>
                    <td>Nama</td>
                    <td>{{ $loan->full_name }}</td>
                </tr>

                <tr>
                    <td>No HP</td>
                    <td>{{ $loan->phone }}</td>
                </tr>

                <tr>
                    <td>Alamat</td>
                    <td>{{ $loan->address }}</td>
                </tr>

                <tr>
                    <td>Pekerjaan</td>
                    <td>{{ $loan->job }}</td>
                </tr>

            </table>

        </div>

        <div class="detail-card">

            <h3>Informasi Pinjaman</h3>

            <table>

                <tr>
                    <td>Total Pinjaman</td>
                    <td>Rp {{ number_format($loan->amount,0,',','.') }}</td>
                </tr>

                <tr>
                    <td>Total Tagihan</td>
                    <td>Rp {{ number_format($loan->total_bill,0,',','.') }}</td>
                </tr>

                <tr>
                    <td>Sisa Tagihan</td>
                    <td>Rp {{ number_format($loan->remaining_amount,0,',','.') }}</td>
                </tr>

                <tr>
                    <td>Bunga</td>
                    <td>{{ $loan->interest_rate }}%</td>
                </tr>

                <tr>
                    <td>Status</td>
                    <td>{{ ucfirst($loan->status) }}</td>
                </tr>

            </table>

        </div>

    </div>

    <div class="progress-card">

        <div class="progress-header">

            <span>Progress Pembayaran</span>

            <strong>{{ $progress }}%</strong>

        </div>

        <div class="progress-bar">

            <div
                class="progress-fill"
                style="width: {{ $progress }}%">
            </div>

        </div>

        <small>

            {{ $paid }} / {{ $total }} Cicilan Lunas

        </small>

    </div>

    <div class="detail-card">

        <h3>Daftar Cicilan</h3>

        @foreach($loan->installments as $item)

            <div class="installment-row">

                <div>

                    <strong>

                        Cicilan {{ $item->installment_number }}

                    </strong>

                    <br>

                    <small>

                        {{ \Carbon\Carbon::parse($item->due_date)->format('d M Y') }}

                    </small>

                </div>

                <div>

                    Rp {{ number_format($item->amount,0,',','.') }}

                </div>

                <div>

                    {{-- Status Pembayaran --}}
                    @if($item->status == 'paid')

                        <span class="badge success">
                            Lunas
                        </span>

                    @elseif($item->due_date < now()->toDateString())

                        <span class="badge danger">
                            Terlambat
                        </span>

                    @else

                        <span class="badge warning">
                            Pending
                        </span>

                    @endif

                    <br><br>

                    {{-- Status Penagihan Collector --}}
                    @if(
                        $item->status == 'pending' &&
                        $item->collection_status == 'pending'
                    )

                        <form
                            action="{{ route('collector.installment.visited',$item->id) }}"
                            method="POST">

                            @csrf
                            @method('PATCH')

                            <button
                                type="submit"
                                class="btn-approve">

                                <i class="fa-solid fa-location-dot"></i>

                                Sudah Ditagih

                            </button>

                        </form>

                    @elseif($item->collection_status == 'visited')

                        <span class="badge success">

                            <i class="fa-solid fa-circle-check"></i>

                            Sudah Ditagih

                        </span>

                    @endif

                </div>

            </div>

        @endforeach

    </div>

</div>

@endsection