<section class="history-card">

    <div class="history-header">

        <h2>Aktivitas Terbaru</h2>

    </div>

    @if($loan)

        <div class="history-item">

            <div class="history-icon">

                💰

            </div>

            <div>

                <strong>Pengajuan Pinjaman</strong>

                <small>

                    {{ $loan->created_at->format('d M Y H:i') }}

                </small>

            </div>

        </div>

        <div class="history-item">

            <div class="history-icon">

                📄

            </div>

            <div>

                <strong>Status Pinjaman</strong>

                <small>

                    {{ ucfirst($loan->status) }}

                </small>

            </div>

        </div>

        @if($loan->approved_at)

        <div class="history-item">

            <div class="history-icon">

                ✅

            </div>

            <div>

                <strong>Pinjaman Disetujui</strong>

                <small>

                    {{ $loan->approved_at->format('d M Y H:i') }}

                </small>

            </div>

        </div>

        @endif

    @else

        <div class="empty-history">

            Belum ada aktivitas.

        </div>

    @endif

</section>