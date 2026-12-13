<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>

<body>
    <div id="app">
        <header class="shop-header">
            <div class="container d-flex flex-wrap align-items-center gap-3">
                <a class="shop-brand" href="{{ url('/') }}">{{ config('app.name', 'Laravel') }}<span>.</span></a>

                <nav class="pill-nav me-auto">
                    <a href="{{ route('katalog') }}"
                        class="pill {{ request()->routeIs('katalog') ? 'active' : '' }}">Katalog</a>
                    @auth
                    @if (Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                        class="pill {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
                    <a href="{{ route('admin.kategori.index') }}"
                        class="pill {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">Kategori</a>
                    <a href="{{ route('admin.produk.index') }}"
                        class="pill {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">Produk</a>
                    <a href="{{ route('admin.pesanan.index') }}"
                        class="pill {{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}">Pesanan</a>
                    @else
                    <a href="{{ route('pesanan.index') }}"
                        class="pill {{ request()->routeIs('pesanan.*') ? 'active' : '' }}">Pesanan Saya</a>
                    @endif
                    @endauth
                </nav>

                <div class="d-flex align-items-center gap-2">
                    @auth
                    @if (Auth::user()->role !== 'admin')
                    <a href="{{ route('keranjang.index') }}" class="pill">
                        Keranjang <span class="bag-count">{{ count(session('keranjang', [])) }}</span>
                    </a>
                    @endif

                    <div class="dropdown">
                        <a class="pill dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">{{ Auth::user()->name }}</a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item" href="{{ route('logout') }}"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                {{ __('Logout') }}
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </div>
                    @else
                    <div class="dropdown">
                        <a class="pill pill-icon" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"
                            aria-label="Menu">&#8942;</a>
                        <div class="dropdown-menu dropdown-menu-end">
                            @if (Route::has('login'))
                            <a class="dropdown-item" href="{{ route('login') }}">Login</a>
                            @endif
                            @if (Route::has('register'))
                            <a class="dropdown-item" href="{{ route('register') }}">Register</a>
                            @endif
                        </div>
                    </div>
                    @endauth
                </div>
            </div>
        </header>

        <main class="py-4">
            @yield('content')
        </main>
    </div>
    {{-- Popup notifikasi --}}
    <div id="toast-area" class="toast-area" aria-live="polite"
        data-success="{{ session('success') }}"
        data-error="{{ session('error') }}"
        data-validasi="{{ $errors->any() ? 'Periksa kembali isian yang ditandai merah.' : '' }}"></div>
    <script>
        window.tampilToast = function(pesan, tipe) {
            var area = document.getElementById('toast-area');
            var el = document.createElement('div');
            el.className = 'app-toast ' + (tipe || 'success');
            el.setAttribute('role', 'alert');

            var teks = document.createElement('span');
            teks.textContent = pesan;

            var tutup = document.createElement('button');
            tutup.type = 'button';
            tutup.className = 'app-toast-close';
            tutup.setAttribute('aria-label', 'Tutup');
            tutup.innerHTML = '&times;';

            el.appendChild(teks);
            el.appendChild(tutup);
            area.appendChild(el);

            function hapus() {
                el.classList.add('hide');
                setTimeout(function() {
                    el.remove();
                }, 250);
            }
            tutup.addEventListener('click', hapus);
            setTimeout(hapus, 4500);
        };

        document.addEventListener('DOMContentLoaded', function() {
            var area = document.getElementById('toast-area');

            if (area.dataset.success) {
                tampilToast(area.dataset.success, 'success');
            }
            if (area.dataset.error) {
                tampilToast(area.dataset.error, 'error');
            }
            if (area.dataset.validasi) {
                tampilToast(area.dataset.validasi, 'error');
            }
        });
    </script>
</body>

</html>