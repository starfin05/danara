<div class="table-card">

    <div class="table-title">

        <h2>Pembayaran Siap Diproses</h2>

    </div>

    @if($verifiedPayments->count())

        <table class="admin-table">

            <thead>

                <tr>

                    <th>Nasabah</th>
                    <th>Collector</th>
                    <th>Nominal</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>

                </tr>

            </thead>

            <tbody>

                @foreach($verifiedPayments as $payment)

                <tr>

                    <td>{{ $payment->loan->full_name }}</td>

                    <td>{{ optional($payment->loan->collector)->name ?? '-' }}</td>

                    <td>
                        Rp {{ number_format($payment->installment->amount,0,',','.') }}
                    </td>

                    <td>
                        {{ $payment->verified_at
                            ? \Carbon\Carbon::parse($payment->verified_at)->format('d M Y')
                            : '-' }}
                    </td>

                    <td>

                        <a
                            href="{{ route('admin.payments.detail',$payment->id) }}"
                            class="btn-detail">

                            Detail

                        </a>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    @else

        <div class="empty-state">

            Belum ada pembayaran yang siap diproses.

        </div>

    @endif

</div>