<x-guest-layout>
    <h2 class="h4 fw-bold text-center mb-1">Masuk ke Akun Anda</h2>
    <p class="text-muted small text-center mb-4">Kelola tiket wisata &amp; pengajuan kunjungan sekolah</p>

    @if (session('status'))
        <div class="alert alert-success small">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold small">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold small">Kata Sandi</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   class="form-control @error('password') is-invalid @enderror" placeholder="••••••••">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>



        <button type="submit" class="btn btn-npr w-100 py-2">
            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
        </button>

        <div class="text-center mt-4 small text-muted">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-npr fw-semibold text-decoration-none">Daftar sekarang</a>
        </div>
    </form>
</x-guest-layout>
