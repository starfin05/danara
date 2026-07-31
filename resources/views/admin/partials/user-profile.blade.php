<div class="card">

    <div class="card-header">

        <h2>Profil Nasabah</h2>

    </div>

    <div class="profile-wrapper">

        {{-- Avatar --}}
        <div class="profile-avatar">

            <div class="avatar-circle">

                {{ strtoupper(substr($user->name,0,1)) }}

            </div>

        </div>

        {{-- Informasi --}}
        <div class="profile-info">

            <div class="info-item">

                <label>Nama Lengkap</label>

                <p>{{ $user->name }}</p>

            </div>

            <div class="info-item">

                <label>Email</label>

                <p>{{ $user->email }}</p>

            </div>

            <div class="info-item">

                <label>No HP</label>

                <p>{{ $user->phone ?? '-' }}</p>

            </div>

            <div class="info-item">

                <label>Role</label>

                <span class="badge badge-success">

                    {{ ucfirst($user->role) }}

                </span>

            </div>

            <div class="info-item">

                <label>Bergabung</label>

                <p>{{ $user->created_at->format('d F Y') }}</p>

            </div>

        </div>

    </div>

</div>