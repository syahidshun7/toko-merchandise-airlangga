<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\ProductWriter;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\ForeignKeyConstraintViolationException;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('admin.products.index', [
            'archived' => false,
            'products' => Product::query()->with(['category', 'coverImage'])->withSum('variants', 'stock')
                ->latest()->orderByDesc('id')->paginate(20),
        ]);
    }

    public function archived(): View
    {
        return view('admin.products.index', [
            'archived' => true,
            'products' => Product::onlyTrashed()->with(['category', 'coverImage'])->withSum('variants', 'stock')
                ->orderByDesc('deleted_at')->orderByDesc('id')->paginate(20),
        ]);
    }

    public function restore(int $id): RedirectResponse
    {
        $product = Product::onlyTrashed()->findOrFail($id);
        $product->is_active = false;
        $product->restore();

        return to_route('admin.products.edit', $product)->with('status', 'Produk dipulihkan sebagai nonaktif. Periksa data dan aktifkan jika sudah siap ditampilkan.');
    }

    public function forceDestroy(int $id): RedirectResponse
    {
        try {
            $paths = DB::transaction(function () use ($id) {
                $product = Product::onlyTrashed()->lockForUpdate()->findOrFail($id);
                if ($product->variants()->whereHas('cartItems')->exists()) {
                    throw ValidationException::withMessages(['product' => 'Produk masih terhubung ke keranjang dan belum dapat dihapus permanen.']);
                }
                $paths = $product->images()->pluck('path')->all();
                $product->forceDelete();
                return $paths;
            });
        } catch (ForeignKeyConstraintViolationException) {
            throw ValidationException::withMessages(['product' => 'Produk masih terhubung ke keranjang dan belum dapat dihapus permanen.']);
        }
        // Keep files shared with another product.
        $paths = array_values(array_diff($paths, \App\Models\ProductImage::whereIn('path', $paths)->pluck('path')->all()));
        Storage::disk('public')->delete($paths);

        return to_route('admin.products.archived')->with('status', 'Produk dan foto dihapus permanen.');
    }

    public function create(): View
    {
        return $this->form(new Product(['is_active' => true, 'is_featured' => false]));
    }

    public function store(ProductRequest $request, ProductWriter $writer): RedirectResponse
    {
        $product = $writer->save(new Product, $request->validated());

        return to_route('admin.products.show', $product)->with('status', 'Produk ditambahkan.');
    }

    public function show(Product $product): View
    {
        $product->load(['category', 'variants', 'images' => fn ($query) => $query->orderBy('sort_order')->orderBy('id')]);

        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product): View
    {
        return $this->form($product->load(['variants', 'images' => fn ($query) => $query->orderBy('sort_order')->orderBy('id')]));
    }

    public function update(ProductRequest $request, Product $product, ProductWriter $writer): RedirectResponse
    {
        $writer->save($product, $request->validated());

        return to_route('admin.products.show', $product)->with('status', 'Produk diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return to_route('admin.products.index')->with('status', 'Produk diarsipkan.');
    }

    private function form(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }
}
