<div class="table-card">

    <div class="table-title">

        <h2>Pengajuan Pinjaman</h2>

    </div>

    <table class="admin-table">

        <thead>

            <tr>

                <th>Nama</th>

                <th>Nominal</th>

                <th>Tenor</th>

                <th>Status</th>

                <th>Aksi</th>

            </tr>

        </thead>

        <tbody>

            @forelse($pendingLoans as $loan)

                <tr>

                    <td>{{ $loan->full_name }}</td>

                    <td>
                        Rp {{ number_format($loan->amount,0,',','.') }}
                    </td>

                    <td>{{ ucfirst($loan->tenor) }}</td>

                    <td>

                        <span class="badge pending">

                            Pending

                        </span>

                    </td>

                    <td>

                        <a href="{{ route('admin.loan.show',$loan->id) }}"
                           class="btn-detail">

                            Detail

                        </a>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="5">

                        Belum ada pengajuan pinjaman.

                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>

</div>