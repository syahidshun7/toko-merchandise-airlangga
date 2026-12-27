<?php
namespace Tests\Feature;

use App\Models\{Category, Product, StoreSetting, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_service_without_stock_and_guests_can_consult(): void
    {
        $this->withoutVite();
        $category = Category::create(['name' => 'Jaringan', 'slug' => 'jaringan']);
        StoreSetting::forceCreate(['id' => 1, 'store_name' => 'Toko', 'school_name' => 'Sekolah', 'whatsapp_number' => '6281234567890']);
        $fields = [
            'name' => 'Perbaikan WiFi', 'description' => 'Pemeriksaan dan perbaikan jaringan.',
            'category_id' => $category->id, 'product_type' => 'service',
            'service_price_type' => 'contact', 'service_available' => 1,
            'service_duration' => '1–2 hari', 'service_location' => 'Lokasi pelanggan',
            'is_active' => 1, 'is_featured' => 0,
        ];
        $this->actingAs(User::factory()->create())->post(route('admin.products.store'), $fields)
            ->assertSessionHasNoErrors()->assertRedirect();
        $product = Product::sole();
        $this->assertTrue($product->isService());
        $this->assertSame(0, $product->variants()->count());
        auth()->logout();
        $this->get(route('store.product', $product->slug))->assertOk()
            ->assertSee('Konsultasi via WhatsApp')->assertSee('Hubungi admin')->assertSee('Lokasi pelanggan')
            ->assertSee(rawurlencode('Halo, saya ingin konsultasi layanan Perbaikan WiFi'), false)
            ->assertDontSee('Masukkan ke Keranjang')->assertDontSee('Stok habis');
        $this->get(route('store.catalog'))->assertOk()->assertSee('Menerima pesanan');
        $product->update(['service_available' => false]);
        $this->get(route('store.product', $product->slug))->assertOk()->assertSee('Sementara penuh')->assertDontSee('Konsultasi via WhatsApp');
    }

    public function test_service_cannot_enter_cart_even_with_legacy_variants(): void
    {
        $this->withoutVite();
        $category = Category::create(['name' => 'Jasa', 'slug' => 'jasa']);
        $product = Product::create(['name' => 'Servis', 'slug' => 'servis', 'category_id' => $category->id,
            'description' => 'Servis', 'base_price' => 50000, 'product_type' => 'service', 'is_active' => true]);
        $variant = $product->variants()->create(['name' => 'Lama', 'stock' => 50, 'price' => 1000]);
        $this->post(route('store.cart.store'), ['variant_id' => $variant->id, 'quantity' => 1])->assertSessionHasErrors('variant_id');
        $this->assertSame(50000, (int) Product::withStoreCard()->sole()->starting_price);
        $product->update(['service_price_type' => 'starting']);
        $this->get(route('store.product', $product->slug))->assertOk()->assertSee('Mulai dari Rp50.000');
    }
}
