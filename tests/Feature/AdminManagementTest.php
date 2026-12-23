<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Media;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
        Storage::fake('public');

        $this->admin = User::where('email', 'admin@chinitastore.com')->firstOrFail();
    }

    public function test_admin_can_create_update_and_delete_a_product(): void
    {
        $category = Category::firstOrFail();

        $this->actingAs($this->admin)->post(route('admin.products.store'), [
            'name' => 'Crema de prueba',
            'slug' => 'crema-de-prueba',
            'category_id' => $category->id,
            'price' => 39.90,
            'sale_price' => 29.90,
            'stock' => 15,
            'is_active' => 1,
            'is_featured' => 1,
            'short_description' => 'Una crema para probar',
            'image' => UploadedFile::fake()->create('crema.jpg', 20, 'image/jpeg'),
            'gallery' => [UploadedFile::fake()->create('crema-2.jpg', 20, 'image/jpeg')],
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::where('slug', 'crema-de-prueba')->firstOrFail();

        $this->assertEquals(29.90, $product->effective_price);
        $this->assertCount(2, $product->images);
        $this->assertTrue($product->images->contains('is_primary', true));

        foreach ($product->images as $image) {
            Storage::disk('public')->assertExists($image->path);
        }

        $this->actingAs($this->admin)->put(route('admin.products.update', $product), [
            'name' => 'Crema actualizada',
            'slug' => 'crema-de-prueba',
            'category_id' => $category->id,
            'price' => 45,
            'stock' => 20,
            'is_active' => 1,
        ])->assertRedirect(route('admin.products.index'));

        $product->refresh();
        $this->assertSame('Crema actualizada', $product->name);
        $this->assertSame(20, $product->stock);

        $this->actingAs($this->admin)->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_admin_can_manage_categories_and_banners(): void
    {
        $this->actingAs($this->admin)->post(route('admin.categories.store'), [
            'name' => 'Cuidado capilar',
            'slug' => 'cuidado-capilar',
            'sort_order' => 3,
            'is_active' => 1,
            'description' => 'Shampoos y acondicionadores',
        ])->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', ['slug' => 'cuidado-capilar']);

        $this->actingAs($this->admin)->post(route('admin.banners.store'), [
            'title' => 'Promo de verano',
            'subtitle' => 'Hasta 40% de descuento',
            'sort_order' => 1,
            'is_active' => 1,
            'image' => UploadedFile::fake()->create('banner.jpg', 20, 'image/jpeg'),
        ])->assertRedirect(route('admin.banners.index'));

        $banner = Banner::where('title', 'Promo de verano')->firstOrFail();
        Storage::disk('public')->assertExists($banner->image_path);
    }

    public function test_admin_can_update_appearance_settings(): void
    {
        $this->actingAs($this->admin)->post(route('admin.appearance.update'), [
            'site_name' => 'Chinita Store Test',
            'site_tagline' => 'Belleza de prueba',
            'theme_primary' => '#123456',
            'theme_primary_dark' => '#0f2233',
            'theme_secondary' => '#eef2ff',
            'theme_accent' => '#b08968',
            'theme_heading_font' => 'Playfair Display',
            'theme_body_font' => 'Inter',
            'hero_title' => 'Nueva coleccion de belleza',
            'hero_cta_text' => 'Comprar',
            'hero_cta_link' => '/productos',
            'announcement_text' => 'Envio gratis',
            'announcement_active' => 1,
            'home_show_featured' => 1,
            'home_show_categories' => 0,
            'home_show_new' => 1,
            'hero_image' => UploadedFile::fake()->create('hero.jpg', 20, 'image/jpeg'),
        ])->assertRedirect(route('admin.appearance.index'));

        $settings = Setting::allAsArray();

        $this->assertSame('Chinita Store Test', $settings['site_name']);
        $this->assertSame('#123456', $settings['theme_primary']);
        $this->assertSame('Nueva coleccion de belleza', $settings['hero_title']);
        $this->assertSame('1', $settings['announcement_active']);
        $this->assertNotEmpty($settings['hero_image']);
        Storage::disk('public')->assertExists($settings['hero_image']);
    }

    public function test_cancelling_an_order_restores_stock_and_reopening_takes_it_back(): void
    {
        $order = Order::where('status', 'pending')->firstOrFail();
        $item = $order->items()->firstOrFail();
        $product = $item->product;

        $stockBefore = $product->stock;

        $this->actingAs($this->admin)
            ->patch(route('admin.orders.status', $order), ['status' => 'cancelled', 'note' => 'Prueba'])
            ->assertRedirect();

        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame($stockBefore + $item->quantity, $product->fresh()->stock);

        $this->actingAs($this->admin)
            ->patch(route('admin.orders.status', $order), ['status' => 'paid'])
            ->assertRedirect();

        $this->assertSame('paid', $order->fresh()->status);
        $this->assertSame($stockBefore, $product->fresh()->stock);
        $this->assertNotNull($order->fresh()->paid_at);
    }

    public function test_admin_can_upload_and_delete_media(): void
    {
        $this->actingAs($this->admin)->post(route('admin.media.store'), [
            'files' => [
                UploadedFile::fake()->create('foto-1.jpg', 20, 'image/jpeg'),
                UploadedFile::fake()->create('foto-2.jpg', 20, 'image/jpeg'),
            ],
        ])->assertRedirect();

        $this->assertSame(2, Media::count());

        $media = Media::firstOrFail();
        Storage::disk('public')->assertExists($media->path);

        $this->actingAs($this->admin)->delete(route('admin.media.destroy', $media))
            ->assertRedirect();

        $this->assertDatabaseMissing('media', ['id' => $media->id]);
        Storage::disk('public')->assertMissing($media->path);
    }
}
