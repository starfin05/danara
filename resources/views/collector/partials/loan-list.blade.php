<div class="collector-section">
    <div class="section-title">
        <h2>Pinjaman Terbaru</h2>
    </div>
    @foreach($loans as $loan)
    <div class="loan-row">
        <div>
            <h4>{{ $loan->full_name }}</h4>
            <small>Rp {{ number_format($loan->total_bill,0,',','.') }}</small>
        </div>
        <a href="{{ route('collector.loan.show', $loan->id) }}" class="btn-detail">
            Detail
        </a>
    </div>
    @endforeach
</div>