@extends('admin.layout')

@section('title', 'Masuk admin')

@section('content')
    <main class="admin-login-shell">
        <a class="login-back" href="{{ route('store.home') }}"><x-store.icon name="left" class="size-4" /> Kembali ke toko</a>
        <div class="admin-login-frame">
            <aside class="admin-login-brand">
                <div class="login-brand-name"><x-store.cart-icon class="size-7" /><span>SMK TI Airlangga<small>Toko Merchandise Sekolah</small></span></div>
                <div class="login-brand-copy">
                    <h2>Kelola koleksi.<br><span>Hadirkan identitas.</span></h2>
                    <p>Produk, stok, dan pre-order sekolah dalam satu tempat.</p>
                </div>
                <img src="{{ asset('images/merchandise-banner-small.webp') }}" width="720" height="480" alt="Ilustrasi merchandise sekolah" class="login-brand-image">
            </aside>
        <section aria-labelledby="login-heading" class="admin-login-form">
            <div class="login-lock" aria-hidden="true"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V6a4 4 0 0 1 8 0v4"/></svg></div>
            <h1 id="login-heading" class="text-3xl font-semibold tracking-tight text-school-blue">Masuk admin</h1>
            <p class="mt-2 text-base leading-relaxed text-slate-600">Selamat datang kembali. Masuk untuk mengelola toko.</p>

            <form method="POST" action="{{ route('admin.login.store') }}" class="mt-8 space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold">Email</label>
                    <input id="email" name="email" type="email" value="{{ is_string(old('email')) ? old('email') : '' }}"
                        autocomplete="username" autocapitalize="none" spellcheck="false" maxlength="255" required
                        @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                        class="mt-2 block min-h-12 w-full rounded-lg border border-slate-400 bg-white px-3 py-2.5 text-base focus:border-school-blue focus:outline-2 focus:outline-offset-2 focus:outline-school-blue aria-invalid:border-red-700">
                    @error('email')
                        <p id="email-error" class="mt-2 text-sm text-red-800">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold">Kata sandi</label>
                    <div class="relative">
                    <input id="password" name="password" type="password" autocomplete="current-password" maxlength="255" required
                        @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                        class="mt-2 block min-h-12 w-full rounded-lg border border-slate-400 bg-white px-3 py-2.5 text-base focus:border-school-blue focus:outline-2 focus:outline-offset-2 focus:outline-school-blue aria-invalid:border-red-700">
                    <button class="login-password-toggle" type="button" data-password-toggle aria-controls="password" aria-pressed="false" aria-label="Tampilkan kata sandi">
                        <svg data-password-eye width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg data-password-eye-off hidden width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 3 18 18M10.6 5.1 12 5c6.5 0 10 7 10 7a19 19 0 0 1-3.1 4M6.5 6.5A20 20 0 0 0 2 12s3.5 7 10 7a11 11 0 0 0 5.5-1.5M10 10a3 3 0 0 0 4 4"/></svg>
                    </button>
                    </div>
                    @error('password')
                        <p id="password-error" class="mt-2 text-sm text-red-800">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="min-h-12 w-full cursor-pointer rounded-lg bg-school-gold px-4 py-2.5 font-bold text-school-blue transition-colors hover:bg-amber-300 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-school-blue motion-reduce:transition-none">
                    Masuk
                </button>
            </form>
            <p class="mt-7 text-center text-xs text-slate-500">Panel pengelolaan merchandise sekolah</p>
        </section>
        </div>
    </main>
@endsection

