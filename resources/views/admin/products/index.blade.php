@extends('admin.layout')

@section('title', $archived ? 'Produk diarsipkan' : 'Produk')

@section('content')
    <x-admin.page :title="$archived ? 'Produk diarsipkan' : 'Produk'">
        <x-slot:actions>
            <a class="admin-button admin-secondary" href="{{ $archived ? route('admin.products.index') : route('admin.products.archived') }}">{{ $archived ? 'Daftar produk' : 'Produk diarsipkan' }}</a>
            <a class="admin-button admin-primary" href="{{ route('admin.products.create') }}">Tambah produk</a>
        </x-slot:actions>

        <ul class="admin-panel divide-y divide-slate-200">
            @forelse ($products as $product)
                <li class="grid items-center gap-3 p-4 sm:grid-cols-[minmax(0,1fr)_auto_auto] sm:gap-6 sm:px-5">
                    <div class="flex min-w-0 items-center gap-3">
                        <div class="grid size-16 shrink-0 place-items-center overflow-hidden rounded-lg border border-slate-200 bg-slate-100 sm:size-20">
                            @if ($product->coverImage)
                                <img class="h-full w-full object-contain" src="{{ asset('storage/'.$product->coverImage->path) }}" alt="Foto {{ $product->name }}" loading="lazy" decoding="async">
                            @else
                                <span class="px-1 text-center text-xs text-slate-500">Belum ada foto</span>
                            @endif
                        </div>
                        <div class="min-w-0">
                        @if ($archived)
                            <p class="font-semibold wrap-break-word">{{ $product->name }}</p>
                            <p class="mt-1 text-xs text-slate-500">Diarsipkan {{ $product->deleted_at->format('d/m/Y H:i') }}</p>
                        @else
                            <a class="admin-link wrap-break-word" href="{{ route('admin.products.show', $product) }}">{{ $product->name }}</a>
                        @endif
                        <p class="mt-1 text-sm text-slate-600">{{ $product->category->name }} · {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}{{ $product->is_featured ? ' · Unggulan' : '' }}</p>
                        </div>
                    </div>
                    <div class="text-sm tabular-nums text-slate-600">
                        <p>{{ $product->displayPrice() }}</p>
                        <p>{{ $product->isService() ? 'Jasa · '.($product->service_available ? 'Menerima pesanan' : 'Sementara penuh') : 'Stok '.($product->variants_sum_stock ?? 0).' unit' }}</p>
                    </div>
                    <div class="flex flex-wrap items-center justify-start gap-2 sm:justify-end">
                        @if ($archived)
                            <form method="POST" action="{{ route('admin.products.restore', $product->id) }}">
                                @csrf @method('PATCH')
                                <button class="admin-button admin-primary" type="submit">Pulihkan</button>
                            </form>
                            <x-admin.delete :action="route('admin.products.force-destroy', $product->id)" :message="'Hapus permanen '.$product->name.' beserta foto dan variannya? Tindakan ini tidak dapat dibatalkan.'" label="Hapus permanen" />
                        @else
                        <a class="admin-button admin-secondary" href="{{ route('admin.products.edit', $product) }}">Edit</a>
                        <x-admin.delete :action="route('admin.products.destroy', $product)" :message="'Arsipkan produk '.$product->name.'?'" label="Arsipkan" />
                        @endif
                    </div>
                </li>
            @empty
                <li class="p-5 text-slate-600">{{ $archived ? 'Belum ada produk yang diarsipkan.' : 'Belum ada produk.' }}</li>
            @endforelse
        </ul>
        <div class="mt-5">{{ $products->links() }}</div>
    </x-admin.page>
@endsection

