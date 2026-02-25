<x-guest-layout>
    <div class="auth-bg">
        <div class="auth-card">

            <h2 style="color:white; font-size:24px; font-weight:700;">Masuk ke E-Izin</h2>
            <p style="color:rgba(255,255,255,0.6); margin-bottom:20px;">
                Kelola perizinan sekolah secara digital.
            </p>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <input type="email" name="email" class="auth-input mb-3" placeholder="Email" required>

                <input type="password" name="password" class="auth-input mb-4" placeholder="Password" required>

                <button class="auth-btn">Masuk</button>
            </form>

            <p style="color:rgba(255,255,255,0.6); margin-top:16px; text-align:center;">
                Belum punya akun?
                <a href="{{ route('register') }}" style="color:#60a5fa;">Daftar</a>
            </p>

        </div>
    </div>
</x-guest-layout>