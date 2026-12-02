<x-guest-layout>
    <h2 class="h4 fw-bold text-center mb-1">Buat Akun Pelanggan</h2>
    <p class="text-muted small text-center mb-4">Daftar untuk memesan tiket wisata &amp; paket sekolah</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label fw-semibold small">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                   class="form-control @error('name') is-invalid @enderror" placeholder="Nama lengkap Anda">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold small">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                   class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label fw-semibold small">Nomor WhatsApp / Telepon <span class="text-muted fw-normal">(Opsional)</span></label>
            <input id="phone" type="text" name="phone" value="{{ old('phone') }}" autocomplete="tel"
                   class="form-control @error('phone') is-invalid @enderror" placeholder="0812xxxxxxxx">
            @error('phone')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold small">Kata Sandi</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label fw-semibold small">Konfirmasi Kata Sandi</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                   class="form-control @error('password_confirmation') is-invalid @enderror" placeholder="Ulangi kata sandi">
            @error('password_confirmation')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-npr w-100 py-2">
            <i class="bi bi-person-plus me-1"></i> Daftar Sekarang
        </button>

        <div class="text-center mt-4 small text-muted">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-npr fw-semibold text-decoration-none">Masuk di sini</a>
        </div>
    </form>
</x-guest-layout>
