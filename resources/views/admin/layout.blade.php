<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') · {{ \App\Models\StoreSetting::forStorefront()->store_name }}</title>
    <link rel="icon" href="{{ asset('images/merchandise.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 font-sans text-slate-950 antialiased selection:bg-amber-200">
    @unless (request()->routeIs('admin.login'))
        <aside class="admin-sidebar">
            <a class="admin-sidebar-brand" href="{{ route('admin.dashboard') }}">
                <span class="admin-brand-icon"><x-store.cart-icon /></span>
                <span>Airlangga<small>Merchandise Admin</small></span>
            </a>
            <nav aria-label="Navigasi admin" class="admin-sidebar-nav">
                @foreach ([
                    'dashboard' => ['Dashboard', 'dashboard', 'home'],
                    'products' => ['Produk', 'products.index', 'shirt'],
                    'archive' => ['Produk diarsipkan', 'products.archived', 'package'],
                    'categories' => ['Kategori', 'categories.index', 'grid'],
                    'banners' => ['Banner', 'banners.index', 'calendar'],
                    'settings' => ['Pengaturan toko', 'settings.edit', 'bag'],
                    'profile' => ['Profil', 'profile.edit', 'book'],
                ] as $prefix => [$label, $route, $icon])
                    <a href="{{ route('admin.'.$route) }}"
                        @if (($prefix === 'archive' ? request()->routeIs('admin.products.archived', 'admin.products.restore') : ($prefix === 'products' ? request()->routeIs('admin.products.*') && !request()->routeIs('admin.products.archived', 'admin.products.restore') : request()->routeIs('admin.'.$prefix, 'admin.'.$prefix.'.*')))) aria-current="page" @endif>
                        <x-store.icon :name="$icon" />{{ $label }}
                    </a>
                @endforeach
            </nav>
            <div class="admin-sidebar-bottom">
                <a href="{{ route('store.home') }}" class="admin-store-link"><x-store.icon name="right" /> Buka etalase</a>
                <p>SMK TI Airlangga Samarinda</p>
            </div>
        </aside>
        <div class="admin-workspace">
            <header class="admin-topbar">
                <span class="font-semibold text-school-blue">@yield('title')</span>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.profile.edit') }}" class="admin-identity">
                        <span class="admin-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                        <span class="hidden text-sm font-semibold sm:block">{{ auth()->user()->name }}</span>
                    </a>
                    <form method="POST" action="{{ route('admin.logout') }}" data-confirm="Yakin ingin keluar dari akun admin?">
                        @csrf
                        <button type="submit" class="admin-button admin-secondary">Keluar</button>
                    </form>
                </div>
            </header>
    @endunless

    @yield('content')

    @unless (request()->routeIs('admin.login'))
        </div>
    @endunless
    <x-confirm-dialog />
</body>
</html>
