<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Perpustakaan</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <div class="auth-bg">
        <!-- Animated Bubbles -->
        <div class="bubble" style="width: 150px; height: 150px; left: 10%; top: 20%; animation-delay: 0s;"></div>
        <div class="bubble" style="width: 80px; height: 80px; left: 80%; top: 15%; animation-delay: 2s;"></div>
        <div class="bubble" style="width: 200px; height: 200px; left: 70%; top: 60%; animation-delay: 4s;"></div>
        <div class="bubble" style="width: 100px; height: 100px; left: 20%; top: 70%; animation-delay: 6s;"></div>

        <div class="auth-card">
            <div style="text-align: center; margin-bottom: 2rem;">
                <!-- Menampilkan logo gambar. Jika logo.png tidak ditemukan, akan fallback ke icon -->
                <img src="{{ asset('images/logo.png') }}" alt="Logo"
                    style="width: 260px; height: auto; margin-bottom: -20px;"
                    onerror="this.style.display='none'; document.getElementById('login-fallback-icon').style.display='inline-block';">
                <i id="login-fallback-icon" class="fas fa-book-open"
                    style="font-size: 3rem; color: var(--primary); margin-bottom: 1rem; display: none;"></i>

                <h2 style="margin: 0; color: var(--primary-dark); font-weight: 800; letter-spacing: 1px;">INTELEAF</h2>
                <p style="color: var(--text-muted); margin-top: 0.5rem;">Login untuk masuk ke sistem</p>
            </div>

            @if($errors->any())
                <div
                    style="background: #fee2e2; color: #b91c1c; padding: 1rem; border-radius: 10px; margin-bottom: 1.5rem; font-size: 0.9rem;">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <input type="email" name="email" class="form-control" placeholder="Email Address"
                    value="{{ old('email') }}" required>
                <input type="password" name="password" class="form-control" placeholder="Password" required>

                <button type="submit" class="btn-premium" style="width: 100%; margin-top: 1rem; padding: 0.8rem;">
                    Sign In <i class="fas fa-arrow-right" style="margin-left: 8px;"></i>
                </button>
            </form>

            <div style="text-align: center; margin-top: 1.5rem; font-size: 0.9rem;">
                <p style="color: var(--text-muted);">Belum punya akun? <a href="{{ route('register') }}"
                        style="color: var(--primary); font-weight: 600; text-decoration: none;">Daftar di sini</a></p>
            </div>
        </div>
    </div>
</body>

</html>