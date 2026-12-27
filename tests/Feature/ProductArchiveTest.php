<?php
namespace Tests\Feature;

use App\Models\{Category, Product, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductArchiveTest extends TestCase
{
    use RefreshDatabase;

    public function test_archived_products_can_be_listed_and_restored_as_inactive(): void
    {
        $this->withoutVite();
        $category = Category::create(['name' => 'Pakaian', 'slug' => 'pakaian']);
        $product = Product::create(['name' => 'Kaus Arsip', 'slug' => 'kaus-arsip', 'description' => 'Kaus sekolah',
            'category_id' => $category->id, 'base_price' => 50000, 'is_active' => true]);
        $variant = $product->variants()->create(['name' => 'M', 'stock' => 5]);
        $this->actingAs(User::factory()->create());
        $this->delete(route('admin.products.destroy', $product))->assertRedirectToRoute('admin.products.index');
        $this->get(route('admin.products.index'))->assertOk()->assertDontSee('Kaus Arsip');
        $this->get(route('admin.products.archived'))->assertOk()->assertSee('Kaus Arsip')->assertSee('Pulihkan');
        $this->get(route('store.product', $product->slug))->assertNotFound();
        $this->patch(route('admin.products.restore', $product->id))->assertRedirectToRoute('admin.products.edit', $product);
        $this->assertFalse($product->fresh()->is_active);
        $this->assertNull($product->fresh()->deleted_at);
        $this->assertSame(5, $variant->fresh()->stock);
        $this->get(route('admin.products.archived'))->assertOk()->assertDontSee('Kaus Arsip');
        $this->get(route('store.product', $product->slug))->assertNotFound();
        $this->patch(route('admin.products.restore', $product->id))->assertNotFound();
    }

    public function test_permanent_delete_removes_only_archived_products_and_their_photos(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');
        $category = Category::create(['name' => 'Pakaian', 'slug' => 'pakaian']);
        $product = Product::create(['name' => 'Kaus', 'slug' => 'kaus', 'description' => 'Kaus', 'category_id' => $category->id, 'base_price' => 1000]);
        $variant = $product->variants()->create(['name' => 'M', 'stock' => 5]);
        $product->images()->create(['path' => 'products/kaus.jpg']);
        \Illuminate\Support\Facades\Storage::disk('public')->put('products/kaus.jpg', 'photo');
        $this->actingAs(User::factory()->create());
        $this->delete(route('admin.products.force-destroy', $product->id))->assertNotFound();
        $product->delete();
        $this->delete(route('admin.products.force-destroy', $product->id))->assertRedirectToRoute('admin.products.archived');
        $this->assertNull(Product::withTrashed()->find($product->id));
        $this->assertDatabaseMissing('product_variants', ['id' => $variant->id]);
        $this->assertDatabaseMissing('product_images', ['product_id' => $product->id]);
        \Illuminate\Support\Facades\Storage::disk('public')->assertMissing('products/kaus.jpg');
    }

    public function test_cart_references_block_permanent_deletion(): void
    {
        $category = Category::create(['name' => 'Pakaian', 'slug' => 'pakaian']);
        $product = Product::create(['name' => 'Kaus', 'slug' => 'kaus', 'description' => 'Kaus', 'category_id' => $category->id, 'base_price' => 1000]);
        $variant = $product->variants()->create(['name' => 'M', 'stock' => 5]);
        $cart = \App\Models\Cart::create(['cart_token' => (string) \Illuminate\Support\Str::uuid(), 'last_activity_at' => now(), 'expires_at' => now()->addDay()]);
        $cart->items()->create(['product_variant_id' => $variant->id, 'quantity' => 1]);
        $product->delete();
        $this->actingAs(User::factory()->create())->delete(route('admin.products.force-destroy', $product->id))->assertSessionHasErrors('product');
        $this->assertNotNull(Product::onlyTrashed()->find($product->id));
    }

    public function test_archive_routes_require_admin_authentication(): void
    {
        $this->get(route('admin.products.archived'))->assertRedirectToRoute('admin.login');
        $this->patch(route('admin.products.restore', 1))->assertRedirectToRoute('admin.login');
        $this->delete(route('admin.products.force-destroy', 1))->assertRedirectToRoute('admin.login');
    }
}
