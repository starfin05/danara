@extends('layouts.admin')

@section('title', 'Detail Pengajuan Pinjaman')

@section('content')

<div class="admin-detail">

    {{-- ==========================================================
        HEADER
    =========================================================== --}}
    <div class="detail-header">

        <div>

            <h1>Detail Pengajuan Pinjaman</h1>

            <p>
                Periksa data nasabah sebelum menyetujui atau menolak pinjaman.
            </p>

            <span class="loan-status status-{{ $loan->status }}">
                {{ strtoupper($loan->status) }}
            </span>

        </div>

        <a href="{{ route('admin.dashboard') }}" class="btn-back">
            ← Kembali
        </a>

    </div>

    {{-- =========================
    RINGKASAN PINJAMAN
========================== --}}

<div class="loan-summary">

    <div class="summary-card">
        <small>Nominal Pinjaman</small>
        <h3>Rp {{ number_format($loan->amount,0,',','.') }}</h3>
    </div>

    <div class="summary-card">
        <small>Bunga</small>
        <h3>Rp {{ number_format($loan->interest_amount,0,',','.') }}</h3>
    </div>

    <div class="summary-card">
        <small>Biaya Admin</small>
        <h3>Rp {{ number_format($loan->admin_fee,0,',','.') }}</h3>
    </div>

    <div class="summary-card">
        <small>Tabungan</small>
        <h3>Rp {{ number_format($loan->saving_amount,0,',','.') }}</h3>
    </div>

    <div class="summary-card">
        <small>Dana Cair</small>
        <h3>Rp {{ number_format($loan->disbursed_amount,0,',','.') }}</h3>
    </div>

    <div class="summary-card success">
        <small>Total Tagihan</small>
        <h3>Rp {{ number_format($loan->total_bill,0,',','.') }}</h3>
    </div>

</div>

    {{-- ==========================================================
        DATA NASABAH
    =========================================================== --}}
    <div class="detail-card">

        <h2>Data Nasabah</h2>

        @if($loan->ktp_photo)

<div class="ktp-card">

    <h3>Foto KTP</h3>

    <img
        src="{{ asset('storage/'.$loan->ktp_photo) }}"
        alt="Foto KTP"
        class="ktp-image">

</div>

@else

<div class="ktp-card empty">

    <h3>Foto KTP</h3>

    <p>Nasabah belum mengunggah foto KTP.</p>

</div>

@endif

        <div class="detail-grid">

            <div>
                <label>Nama Lengkap</label>
                <p>{{ $loan->full_name }}</p>
            </div>

            <div>
                <label>No. HP</label>
                <p>{{ $loan->phone }}</p>
            </div>

            <div>
                <label>Pekerjaan</label>
                <p>{{ $loan->job }}</p>
            </div>

            <div>
                <label>Alamat</label>
                <p>{{ $loan->address }}</p>
            </div>

        </div>

    </div>

    {{-- ==========================================================
        KONTAK DARURAT
    =========================================================== --}}
    <div class="detail-card">

        <h2>Kontak Darurat</h2>

        <div class="detail-grid">

            <div>
                <label>Nama</label>
                <p>{{ $loan->emergency_name }}</p>
            </div>

            <div>
                <label>No. HP</label>
                <p>{{ $loan->emergency_phone }}</p>
            </div>

            <div>
                <label>Hubungan</label>
                <p>{{ $loan->emergency_relation }}</p>
            </div>

        </div>

    </div>

    {{-- ==========================================================
        DETAIL PINJAMAN
    =========================================================== --}}
    <div class="detail-card">

        <h2>Detail Pinjaman</h2>

        <div class="detail-grid">

            <div>
                <label>Nominal Pinjaman</label>
                <p>
                    Rp {{ number_format($loan->amount, 0, ',', '.') }}
                </p>
            </div>

            <div>
                <label>Bunga</label>
                <p>{{ $loan->interest_rate }}%</p>
            </div>

            <div>
                <label>Biaya Admin</label>
                <p>
                    Rp {{ number_format($loan->admin_fee, 0, ',', '.') }}
                </p>
            </div>

            <div>
                <label>Tabungan Wajib</label>
                <p>
                    Rp {{ number_format($loan->saving_amount, 0, ',', '.') }}
                </p>
            </div>

            <div>
                <label>Dana Diterima Nasabah</label>
                <p>
                    Rp {{ number_format($loan->disbursed_amount, 0, ',', '.') }}
                </p>
            </div>

            <div>
                <label>Total Tagihan</label>
                <p>
                    Rp {{ number_format($loan->total_bill, 0, ',', '.') }}
                </p>
            </div>

            <div>
                <label>Tenor</label>
                <p>{{ ucfirst($loan->tenor) }}</p>
            </div>

            <div>
                <label>Jumlah Cicilan</label>
                <p>
                    {{ $loan->installment }}
                    {{ $loan->tenor == 'harian' ? 'Hari' : 'Minggu' }}
                </p>
            </div>

        </div>

    </div>

    {{-- ==========================================================
        TUJUAN PINJAMAN
    =========================================================== --}}
    <div class="detail-card">

        <h2>Tujuan Pinjaman</h2>

        <p>{{ $loan->purpose }}</p>

        @if ($loan->note)

            <hr>

            <label>Catatan Tambahan</label>

            <p>{{ $loan->note }}</p>

        @endif

    </div>

    {{-- ==========================================================
        AKSI ADMIN
    =========================================================== --}}
    @if ($loan->status == 'pending')

<div class="detail-action">

            <form
    action="{{ route('admin.loan.approve', $loan->id) }}"
    method="POST"
    class="ajax-loan-form">
    @csrf
    @method('PATCH')

    <div class="collector-select">

        <label>Pilih Collector</label>

        <select
            name="collector_id"
            required>

            <option value="">-- Pilih Collector --</option>

            @foreach($collectors as $collector)

                <option value="{{ $collector->id }}">

                    {{ $collector->user->name }}

                </option>

            @endforeach

        </select>

    </div>

    <button
        type="submit"
        class="btn-approve">

        <i class="fa-solid fa-circle-check"></i>

        Setujui Pinjaman

    </button>

</form>

            <form
                action="{{ route('admin.loan.reject', $loan->id) }}"
                method="POST">

                @csrf
                @method('PATCH')

                <button
                    type="submit"
                    class="btn-reject">

                    <i class="fa-solid fa-circle-xmark"></i>
                    Tolak Pinjaman

                </button>

            </form>

        </div>

    @else

        <div class="detail-card">

            <h2>Status Pengajuan</h2>

            <p>

                Pengajuan ini sudah
                <strong>{{ strtoupper($loan->status) }}</strong>.

            </p>

        </div>

    @endif

</div>

@push('scripts')
<script>
document.querySelectorAll('.ajax-loan-form').forEach(function (form) {
    form.addEventListener('submit', async function (e) {
        e.preventDefault();

        const btn = form.querySelector('button[type="submit"]');
        const originalText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = 'Memproses...';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: { 'Accept': 'application/json' },
                body: new FormData(form),
            });
            const data = await response.json();

            if (data.success) {
                document.querySelector('.detail-action').innerHTML =
                    '<div class="detail-card"><h2>Status Pengajuan</h2><p>' +
                    data.message + '</p></div>';

                const badge = document.querySelector('.loan-status');
                if (badge) {
                    badge.textContent = data.status.toUpperCase();
                    badge.className = 'loan-status status-' + data.status;
                }
            } else {
                alert(data.message);
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        } catch (err) {
            alert('Terjadi kesalahan, coba lagi.');
            btn.disabled = false;
            btn.innerHTML = originalText;
        }
    });
});
</script>
@endpush

@endsection