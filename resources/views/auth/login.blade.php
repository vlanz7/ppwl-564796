<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Hoshizora Gakuin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="auth-page auth-login">
    <main class="auth-shell">
        <section class="auth-visual" aria-label="Hoshizora Gakuin">
            <div class="auth-visual-overlay"></div>

            <div class="auth-visual-copy">
                <h1>Mulai langkahmu<em> menuju Jepang!</em></h1>
                <h6>Temukan program pelatihan yang tepat dan persiapkan masa depanmu bersama Hoshizora Gakuin.</h6>
            </div>
        </section>

        <section class="auth-form-side">
            <div class="auth-form-wrap">

                <div class="auth-heading">
                    <h2>Login ke akunmu</h2>
                    <p>Silakan login untuk melanjutkan aktivitas di Hoshizora Gakuin.</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger auth-alert" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ url('/login') }}" class="auth-form">
                    @csrf
                    <div class="mb-4">
                        <label for="email" class="form-label">Alamat email</label>
                        <input type="email" id="email" name="email"
                               class="form-control auth-input"
                               placeholder="nama@email.com"
                               value="{{ old('email') }}" autocomplete="email"
                               required autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password"
                               class="form-control auth-input"
                               placeholder="Masukkan password"
                               autocomplete="current-password" required>
                    </div>

                    <div class="auth-form-options">
                        <div class="form-check">
                            <input type="checkbox" name="remember" id="remember"
                                   class="form-check-input">
                            <label for="remember" class="form-check-label">Ingat saya</label>
                        </div>
                    </div>

                    <button type="submit" class="btn auth-submit w-100">
                        Masuk <span aria-hidden="true"></span>
                    </button>
                </form>
                <div class="text-center mt-3">
                    <a href="{{ route('google.redirect') }}"
                    class="btn btn-outline-primary w-100">
                        <i class="fab fa-google me-2"></i>
                        Login dengan Google
                    </a>
                </div>
                <p class="auth-switch">
                    Belum memiliki akun?
                    <a href="{{ url('/register') }}">Daftar sekarang</a><br><br>
                    <span>© {{ date('Y') }} Hoshizora Gakuin</span>
                </p>
            </div>
        </section>
    </main>
</body>
</html>
