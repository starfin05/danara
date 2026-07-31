<div class="collector-section">

    <div class="section-title">

        <h2>Penagihan Hari Ini</h2>

    </div>

    @forelse($todayInstallments as $installment)

        <div class="bill-card">

            <div class="bill-left">

                <h4>
                    {{ $installment->loan->full_name }}
                </h4>

                <small>

                    Angsuran {{ $installment->installment_number }}

                    •

                    {{ $installment->due_date->format('d M Y') }}

                </small>

            </div>

            <div class="bill-right">

                <strong>

                    Rp {{ number_format($installment->amount,0,',','.') }}

                </strong>

            </div>

        </div>

    @empty

        <div class="empty-card">

            🎉 Tidak ada penagihan hari ini.

        </div>

    @endforelse

</div>