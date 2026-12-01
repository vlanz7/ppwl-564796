<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrasi | Hoshizora Gakuin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body class="auth-page auth-register">
    <main class="auth-shell">

        <section class="auth-form-side">
            <div class="auth-form-wrap">

                <div class="auth-heading">
                    <h2>Buat akun baru</h2>
                    <p>Daftar dan mulai perjalananmu bersama Hoshizora Gakuin.</p>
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

                <form method="POST" action="{{ url('/register') }}" class="auth-form">
                    @csrf

                    <div class="mb-4">
                        <label for="email" class="form-label">Alamat email</label>
                        <input type="email"
                               id="email"
                               name="email"
                               class="form-control auth-input"
                               placeholder="nama@email.com"
                               value="{{ old('email') }}"
                               autocomplete="email"
                               required
                               autofocus>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control auth-input"
                               placeholder="Buat password"
                               autocomplete="new-password"
                               required>
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">
                            Konfirmasi password
                        </label>
                        <input type="password"
                               id="password_confirmation"
                               name="password_confirmation"
                               class="form-control auth-input"
                               placeholder="Ulangi password"
                               autocomplete="new-password"
                               required>
                    </div>

                    <button type="submit" class="btn auth-submit w-100">
                        Daftar <span aria-hidden="true"></span>
                    </button>
                </form>

                <p class="auth-switch">
                    Sudah memiliki akun?
                    <a href="{{ url('/login') }}">Login sekarang</a>
                    <br><br>
                    <span>© {{ date('Y') }} Hoshizora Gakuin</span>
                </p>
            </div>
        </section>

        <section class="auth-visual" aria-label="Hoshizora Gakuin">
            <div class="auth-visual-overlay"></div>

            <div class="auth-visual-copy">
                <h1>Belajar Bahasa Jepang
                    <em>Bersama Kami!</em>
                </h1>
                <h6>
                    Bergabunglah bersama Hoshizora Gakuin dan persiapkan
                    langkahmu menuju masa depan di Jepang.
                </h6>
            </div>
        </section>

    </main>
</body>
</html>
