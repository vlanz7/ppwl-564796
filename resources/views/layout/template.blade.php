<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}"><link rel="stylesheet" href="{{ asset('css/lightbox.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.10.0/css/bootstrap-datepicker3.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <title>@yield('title')</title>
</head>
<body class="@yield('home-page')">
<header class="hg-navbar">
    <a class="hg-brand" href="{{ route('home') }}"><img class="hg-brand-logo" src="{{ asset('images/hoshizora-logo.png') }}" alt="Logo Hoshizora Gakuin"><span>Hoshizora <b>Gakuin</b></span></a>
    @auth
    <nav class="hg-nav" aria-label="Navigasi utama">
        <a href="{{ route('home') }}#home" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
        <a href="{{ route('home') }}#about">About</a><a href="{{ route('home') }}#program">Program</a>
        <a href="{{ route('home') }}#galeri-preview" class="{{ request()->routeIs('galeri.*') ? 'active' : '' }}">Galeri</a>
        <a href="{{ route('home') }}#contact">Kontak</a>
        @if(auth()->user()->level === 'admin')<a class="hg-nav-cta" href="{{ route('pendaftaran.index') }}">Dashboard Admin</a>@else<a class="hg-nav-cta" href="{{ route('pendaftaran.create') }}">Daftar Sekarang</a>@endif
    </nav>
    @if (auth()->user()->level === 'admin')
        <div class="dropdown hg-notification">
            <button class="btn btn-link dropdown-toggle"
                    type="button"
                    id="notificationDropdown"
                    data-toggle="dropdown"
                    aria-haspopup="true"
                    aria-expanded="false">

                <i class="fas fa-bell"></i>

                @if (auth()->user()->unreadNotifications->count() > 0)
                    <span class="notification-badge">
                        {{ auth()->user()->unreadNotifications->count() }}
                    </span>
                @endif
            </button>

            <div class="dropdown-menu dropdown-menu-right notification-menu"
                aria-labelledby="notificationDropdown">

                <h6 class="dropdown-header">Notifikasi Admin</h6>

                @forelse (auth()->user()->notifications()->latest()->take(5)->get() as $notification)
                    <div class="dropdown-item notification-item
                        {{ $notification->read_at ? '' : 'notification-unread' }}">

                        <strong>
                            {{ $notification->data['message'] ?? 'Notifikasi baru' }}
                        </strong>

                        <small class="d-block">
                            Email: {{ $notification->data['email'] ?? '-' }}
                        </small>

                        <small class="d-block">
                            Waktu:
                            {{ $notification->data['login_at'] ?? '-' }}
                        </small>
                    </div>
                @empty
                    <div class="dropdown-item">
                        Belum ada notifikasi.
                    </div>
                @endforelse

                <div class="dropdown-divider"></div>

                <form action="{{ route('notifications.markAllRead') }}"
                    method="POST">
                    @csrf

                    <button type="submit" class="dropdown-item text-center">
                        Tandai Semua Dibaca
                    </button>
                </form>
            </div>
        </div>
    @endif
    <div class="hg-user-menu"><span class="hg-user-icon" title="Akun">{{ strtoupper(substr(auth()->user()->email,0,1)) }}</span><span class="hg-user-email">{{ auth()->user()->email }}</span><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="hg-logout">Logout</button></form></div>
    @endauth
</header>
@if(!request()->routeIs('home'))
    <section class="hero hg-inner-hero">@yield('headline')@yield('subheadline')@hasSection('buttonText')<a href="@yield('buttonLink')" class="btn btn-add">@yield('buttonText')</a>@endif</section>
@endif
<main>@yield('content')</main>
<footer class="hg-footer"><div class="hg-footer-info"><strong>Hoshizora Gakuin</strong><p>Lembaga pelatihan kerja Jepang terpercaya dengan pengalaman lebih dari 10 tahun. Membantu tenaga kerja Indonesia mewujudkan karir impian di Negeri Sakura.</p></div><div class="footer-col"><strong>Alamat Kantor</strong><br>Jalan Lontar street No. 3, Menteng Atas,<br>Setiabudi, Jakarta Selatan 12960</div><div class="footer-col"><strong>Hubungi Kami</strong><br>+62 895-3658-09922<br>keishamanda03@gmail.com<br>@hoshizoragakuin</div><p class="hg-copyright">&copy; 2026 Hoshizora Gakuin. Hak cipta dilindungi.</p></footer>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script><script src="{{ asset('js/lightbox.min.js') }}"></script><script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script><script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.10.0/js/bootstrap-datepicker.min.js"></script><script src="{{ asset('js/script.js') }}"></script><script>$(document).ready(function(){ $('.date').datepicker({format:'yyyy/mm/dd',autoclose:true}); });</script>
</body></html>
