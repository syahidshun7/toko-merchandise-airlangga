<?php
namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\ShowcaseCatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ShowcaseSeederTest extends TestCase
{
    use RefreshDatabase;
    public function test_showcase_has_images_and_reruns_preserve_edits_and_archives(): void
    {
        Storage::fake('public');
        $this->seed(ShowcaseCatalogSeeder::class);
        $this->assertSame(12, Product::count());
        $this->assertSame(2, Product::where('product_type', 'service')->count());
        $this->assertSame(4, Product::where('is_preorder', true)->count());
        foreach (Product::with('images')->get() as $product) {
            $this->assertCount(1, $product->images);
            Storage::disk('public')->assertExists($product->images->first()->path);
        }
        $edited = Product::first();
        $edited->update(['name' => 'Nama diubah admin']);
        $archived = Product::whereKeyNot($edited->id)->first();
        $archived->delete();
        $this->seed(ShowcaseCatalogSeeder::class);
        $this->assertSame(12, Product::withTrashed()->count());
        $this->assertSame('Nama diubah admin', $edited->fresh()->name);
        $this->assertNotNull($archived->fresh()->deleted_at);
    }
}
