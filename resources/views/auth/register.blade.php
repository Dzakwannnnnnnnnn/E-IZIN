<x-guest-layout>
    <div class="auth-bg">
        <div class="auth-card">

            <h2 style="color:white; font-size:24px; font-weight:700;">Buat Akun Baru</h2>
            <p style="color:rgba(255,255,255,0.6); margin-bottom:20px;">
                Daftar untuk mulai menggunakan sistem.
            </p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <input name="name" class="auth-input mb-3" placeholder="Nama Lengkap" required>

                <input type="email" name="email" class="auth-input mb-3" placeholder="Email" required>

                <input type="password" name="password" class="auth-input mb-3" placeholder="Password" required>

                <input type="password" name="password_confirmation" class="auth-input mb-4"
                    placeholder="Konfirmasi Password" required>

                <button class="auth-btn">Daftar</button>
            </form>

            <p style="color:rgba(255,255,255,0.6); margin-top:16px; text-align:center;">
                Sudah punya akun?
                <a href="{{ route('login') }}" style="color:#60a5fa;">Masuk</a>
            </p>

        </div>
    </div>
</x-guest-layout>