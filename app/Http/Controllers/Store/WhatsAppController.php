<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use App\Services\CartService;
use App\Services\WhatsAppService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WhatsAppController extends Controller
{
    public function __invoke(Request $request, CartService $cart, WhatsAppService $whatsapp): RedirectResponse
    {
        $data = $request->validate([
            'selection_enabled' => ['sometimes', 'in:1'],
            'selected_items' => ['sometimes', 'array', 'max:500'],
            'selected_items.*' => ['required', 'integer', 'min:1', 'distinct'],
        ]);
        return DB::transaction(function () use ($request, $cart, $whatsapp, $data) {
            $summary = $cart->summary($request->session());

            if ($summary['lines']->isEmpty()) {
                return to_route('store.cart.index')->withErrors(['checkout' => 'Keranjang kosong atau sudah kedaluwarsa.']);
            }

            if (isset($data['selection_enabled'])) {
                $ids = array_map('intval', $data['selected_items'] ?? []);
                $owned = $summary['lines']->pluck('item.id')->all();
                if (array_diff($ids, $owned) !== []) {
                    return to_route('store.cart.index')->withErrors(['checkout' => 'Pilihan item keranjang tidak valid.']);
                }
                $summary['lines'] = $summary['lines']->filter(fn ($line) => in_array($line['item']->id, $ids, true))->values();
                if ($summary['lines']->isEmpty()) {
                    return to_route('store.cart.index')->withErrors(['checkout' => 'Pilih minimal satu produk untuk checkout.']);
                }
                $summary['hasUnavailable'] = $summary['lines']->contains(fn ($line) => ! $line['available']);
                $summary['total'] = \Brick\Math\BigInteger::zero();
                foreach ($summary['lines'] as $line) {
                    if ($line['subtotal'] !== null) $summary['total'] = $summary['total']->plus($line['subtotal']);
                }
            }

            if ($summary['hasUnavailable']) {
                return to_route('store.cart.index')->withErrors([
                    'checkout' => 'Stok atau ketersediaan produk berubah. Periksa isi keranjang sebelum memesan.',
                ]);
            }

            $number = StoreSetting::forStorefront()->whatsapp_number;

            if (! $whatsapp->isConfigured($number)) {
                return to_route('store.cart.index')->withErrors(['checkout' => 'Nomor WhatsApp toko belum dikonfigurasi.']);
            }

            return redirect()->away($whatsapp->orderUrl($number, $summary), 303);
        });
    }
}
