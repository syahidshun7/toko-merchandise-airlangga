<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BannerTest extends TestCase
{
    use RefreshDatabase;

    public function test_opening_banner_is_editable_and_does_not_reappear_when_deleted(): void
    {
        $this->withoutVite();
        $banner = Banner::where('image_path', 'defaults/merchandise-banner.webp')->sole();
        $this->actingAs(User::factory()->create());
        $this->patch(route('admin.banners.update', $banner), [
            'title' => 'Koleksi Baru', 'highlight' => 'Sekolah Kita', 'badge' => 'Toko Resmi',
            'button_label' => 'Jelajahi', 'link' => '/katalog', 'sort_order' => 0, 'is_active' => 1,
        ])->assertSessionHasNoErrors();
        $this->get(route('store.home'))->assertOk()->assertSee('Koleksi Baru')->assertSee('Sekolah Kita')->assertSee('Jelajahi');
        $this->delete(route('admin.banners.destroy', $banner))->assertRedirectToRoute('admin.banners.index');
        $this->get(route('store.home'))->assertOk()->assertDontSee('data-banner-slide', false)->assertDontSee('Official Store');
    }

    public function test_identity_can_be_updated_from_store_settings_without_changing_account(): void
    {
        $this->withoutVite();
        \App\Models\StoreSetting::forceCreate(['id' => 1, 'store_name' => 'Toko', 'school_name' => 'Sekolah']);
        $admin = User::factory()->create();
        $this->actingAs($admin)->patch(route('admin.settings.update'), ['store_name' => 'Toko Baru', 'school_name' => 'Sekolah Baru'])
            ->assertSessionHasNoErrors()->assertRedirectToRoute('admin.settings.edit');
        $this->assertSame($admin->name, $admin->fresh()->name);
        $this->get(route('store.home'))->assertOk()->assertSee('Toko Baru')->assertSee('Sekolah Baru');
        $this->get(route('admin.settings.edit'))->assertOk()->assertSee('Identitas aplikasi');
        $this->get(route('admin.profile.edit'))->assertOk()->assertDontSee('name="store_name"', false);
        auth()->logout();
        $this->patch(route('admin.settings.update'), ['store_name' => 'Lain', 'school_name' => 'Lain'])->assertRedirectToRoute('admin.login');
    }

    public function test_admin_can_manage_banners_and_only_active_banners_appear(): void
    {
        $this->withoutVite();
        Storage::fake('public');

        $this->get(route('admin.banners.index'))->assertRedirectToRoute('admin.login');
        $this->actingAs(User::factory()->create());
        $this->get(route('admin.banners.create'))->assertOk();

        $data = ['title' => 'Promosi sekolah', 'sort_order' => 20, 'is_active' => 1];
        $this->post(route('admin.banners.store'), $data + ['image' => UploadedFile::fake()->image('banner.png')])
            ->assertSessionHasNoErrors()->assertRedirectToRoute('admin.banners.index');

        $banner = Banner::where('title', 'Promosi sekolah')->sole();
        $this->get(route('admin.banners.index'))->assertOk()->assertSee($banner->title);
        $this->get(route('admin.banners.edit', $banner))->assertOk();
        $this->get(route('store.home'))->assertOk()->assertSee($banner->title);

        $oldImage = $banner->image_path;
        Storage::disk('public')->assertExists($oldImage);
        $this->patch(route('admin.banners.update', $banner), array_replace($data, [
            'is_active' => 0,
            'image' => UploadedFile::fake()->image('replacement.png'),
        ]))->assertSessionHasNoErrors()->assertRedirectToRoute('admin.banners.index');

        $newImage = $banner->fresh()->image_path;
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($newImage);
        $this->get(route('store.home'))->assertOk()->assertDontSee($banner->title);
        $this->delete(route('admin.banners.destroy', $banner))->assertRedirectToRoute('admin.banners.index');
        $this->assertModelMissing($banner);
        Storage::disk('public')->assertMissing($newImage);
    }
}
