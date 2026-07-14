@if(!$hasLoan)

<div class="loan-card empty">

    <h3>Belum memiliki pinjaman</h3>

    <p>
        Anda belum pernah mengajukan pinjaman.
        Klik tombol di bawah untuk mulai mengajukan.
    </p>

    <a href="#" class="btn-ajukan">
        Ajukan Pinjaman
    </a>

</div>

@else

<div class="loan-card">
    Data pinjaman akan tampil di sini.
</div>

@endif