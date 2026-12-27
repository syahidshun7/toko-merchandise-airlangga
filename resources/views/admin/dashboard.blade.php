@extends('admin.layout')

@section('title', 'Dashboard admin')

@section('content')
    <x-admin.page title="Dashboard admin" :description="'Selamat datang, '.auth()->user()->name.'. Pantau katalog dan ketersediaan produk di sini.'">
        <x-slot:actions>
            <a class="admin-button admin-primary gap-2" href="{{ route('admin.products.create') }}"><span aria-hidden="true">+</span> Tambah produk</a>
        </x-slot:actions>

        <dl class="admin-overview-grid">
            @foreach ($stats as $label => $total)
                @php($icon = match ($label) {
                    'Total kategori' => 'grid',
                    'Stok habis', 'Stok menipis' => 'package',
                    default => 'shirt',
                })
                <div class="admin-overview-card">
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-sm font-semibold text-slate-600">{{ $label }}</dt>
                        <span class="admin-stat-icon {{ in_array($label, ['Stok habis', 'Stok menipis']) && $total > 0 ? 'admin-stat-warning' : '' }}"><x-store.icon :name="$icon" /></span>
                    </div>
                    <dd class="mt-1 text-3xl font-bold tabular-nums tracking-tight text-school-blue">{{ number_format($total, 0, ',', '.') }}</dd>
                    @if ($label === 'Stok menipis')
                        <p class="mt-2 text-xs text-slate-600">Total stok 1–{{ $threshold }} unit per produk</p>
                    @endif
                </div>
            @endforeach
        </dl>

        <div class="admin-dashboard-content">
            <section aria-labelledby="latest-heading" class="admin-panel min-w-0">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 px-5 py-4">
                    <div>
                        <h2 id="latest-heading" class="text-lg font-bold text-school-blue">Produk terbaru</h2>
                        <p class="mt-1 text-sm text-slate-500">Produk terakhir yang ditambahkan ke katalog.</p>
                    </div>
                    <a class="admin-link text-sm" href="{{ route('admin.products.index') }}">Semua produk →</a>
                </div>
                <ul class="divide-y divide-slate-200">
                    @forelse ($latest as $product)
                        @php($stock = $product->variants_sum_stock ?? 0)
                        <li class="admin-recent-product">
                            <span class="admin-product-symbol" aria-hidden="true"><x-store.icon name="shirt" /></span>
                            <div class="min-w-0">
                                <a class="admin-link block wrap-anywhere" href="{{ route('admin.products.show', $product) }}">{{ $product->name }}</a>
                                <p class="mt-1 text-xs text-slate-500">{{ $product->category->name }} · {{ $product->displayPrice() }}</p>
                            </div>
                            <div class="admin-product-state">
                                <span class="admin-status {{ $product->is_active ? 'admin-status-active' : '' }}">{{ $product->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                <span class="text-xs tabular-nums {{ $stock == 0 ? 'text-red-800' : 'text-slate-600' }}">{{ $product->isService() ? ($product->service_available ? 'Menerima pesanan' : 'Sementara penuh') : ($product->is_preorder ? 'Pre-order' : $stock.' unit') }}</span>
                            </div>
                            <a class="admin-edit-link" href="{{ route('admin.products.edit', $product) }}" aria-label="Edit {{ $product->name }}"><x-store.icon name="right" /></a>
                        </li>
                    @empty
                        <li class="px-5 py-8 text-slate-600">Belum ada produk. Tambahkan produk untuk mulai mengisi katalog.</li>
                    @endforelse
                </ul>
            </section>

            <aside class="admin-panel self-start p-5" aria-labelledby="manage-heading">
                <h2 id="manage-heading" class="text-lg font-bold text-school-blue">Kelola toko</h2>
                <div class="mt-3 divide-y divide-slate-200">
                    @foreach ([
                        ['categories.create', 'Kategori baru', 'Susun koleksi produk', 'grid'],
                        ['banners.index', 'Banner promosi', 'Atur slide di beranda', 'calendar'],
                        ['settings.edit', 'Pengaturan toko', 'Identitas dan kontak WhatsApp', 'bag'],
                    ] as [$route, $label, $description, $icon])
                        <a class="admin-quick-link" href="{{ route('admin.'.$route) }}">
                            <x-store.icon :name="$icon" />
                            <span class="min-w-0"><strong>{{ $label }}</strong><small>{{ $description }}</small></span>
                            <x-store.icon name="right" class="size-4" />
                        </a>
                    @endforeach
                </div>
                <a class="admin-button admin-secondary mt-4 w-full" href="{{ route('store.home') }}">Lihat etalase toko</a>
            </aside>
        </div>
    </x-admin.page>
@endsection
