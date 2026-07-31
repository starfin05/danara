<div class="collector-hero">

    <div>

        <h1>
            Selamat Datang,
            {{ $collector->name }}
        </h1>

        <p>

            Area Penagihan

            <strong>{{ $collector->area }}</strong>

        </p>

    </div>

    <div class="hero-date">

        {{ now()->translatedFormat('l, d F Y') }}

    </div>

</div>