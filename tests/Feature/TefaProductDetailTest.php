<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TefaProductDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_catalog_links_to_a_dedicated_tefa_detail_page(): void
    {
        $category = Category::create([
            'name' => 'Website',
            'slug' => 'website',
        ]);
        $product = Product::create([
            'category_id' => $category->id,
            'title' => 'Katalog Digital',
            'slug' => 'katalog-digital',
            'description' => '<p>Platform katalog <strong>produk inovasi</strong>.</p>',
            'youtube_url' => 'https://www.youtube.com/watch?v=abcdefghijk',
            'live_preview_url' => 'https://example.com/demo',
            'price' => 120000,
            'price_unit' => 'per lisensi',
            'technical_specifications' => '<p>Berjalan di browser modern.</p>',
            'order_shipping_info' => '<p>Aktivasi dikirim melalui email setelah konfirmasi.</p>',
        ]);
        ProductImage::create([
            'product_id' => $product->id,
            'image_path' => 'products/katalog-digital.png',
        ]);
        ProductImage::create([
            'product_id' => $product->id,
            'image_path' => 'products/katalog-digital-detail.png',
        ]);
        Product::create([
            'category_id' => $category->id,
            'title' => 'Portal Informasi Kampus',
            'slug' => 'portal-informasi-kampus',
            'description' => '<p>Informasi kampus.</p>',
            'youtube_url' => '',
            'price' => 750000,
            'price_unit' => 'per proyek',
        ]);
        Setting::getSolo()->update(['tefa_whatsapp_number' => '+62 812-3456-7890']);

        $this->get(route('public.tefa'))
            ->assertOk()
            ->assertSee(route('public.tefa.show', $product), false)
            ->assertSee(__('public.tefa.sort_by'))
            ->assertSee(__('public.tefa.search_placeholder'))
            ->assertSee('Rp120.000');

        $this->get(route('public.tefa.show', $product))
            ->assertOk()
            ->assertSee('Katalog Digital')
            ->assertSee('Website')
            ->assertSee('<strong>produk inovasi</strong>', false)
            ->assertSee('storage/products/katalog-digital.png')
            ->assertSee('storage/products/katalog-digital-detail.png')
            ->assertSee(__('public.tefa.product_gallery'))
            ->assertSee(__('public.tefa.show_slide', ['number' => 2]))
            ->assertSee('https://www.youtube.com/embed/abcdefghijk?autoplay=1&amp;enablejsapi=1', false)
            ->assertSee('https://example.com/demo')
            ->assertSee(__('public.tefa.related_products'))
            ->assertSee('Portal Informasi Kampus')
            ->assertSee(__('public.tefa.product_actions'))
            ->assertSee('Rp120.000')
            ->assertSee('Rp750.000')
            ->assertSee('per lisensi')
            ->assertSee(__('public.tefa.estimated_subtotal'))
            ->assertSee(__('public.tefa.tab_description_quality'))
            ->assertSee('Berjalan di browser modern.')
            ->assertSee('Aktivasi dikirim melalui email setelah konfirmasi.')
            ->assertSee('6281234567890')
            ->assertSee(__('public.tefa.whatsapp_order'));
    }

    public function test_unknown_tefa_product_returns_not_found(): void
    {
        $this->get('/tefa/produk-tidak-ada')->assertNotFound();
    }

    public function test_whatsapp_order_action_is_unavailable_until_number_is_configured(): void
    {
        $category = Category::create([
            'name' => 'Website',
            'slug' => 'website',
        ]);
        $product = Product::create([
            'category_id' => $category->id,
            'title' => 'Portal Kampus',
            'slug' => 'portal-kampus',
            'description' => 'Portal informasi.',
            'youtube_url' => '',
        ]);

        $this->get(route('public.tefa.show', $product))
            ->assertOk()
            ->assertSee(__('public.tefa.whatsapp_order'))
            ->assertSee(__('public.tefa.whatsapp_setup_hint'))
            ->assertSee('disabled class="inline-flex cursor-not-allowed', false)
            ->assertDontSee(':href="orderUrl"', false);
    }

    public function test_product_can_be_saved_without_video_or_live_preview_urls(): void
    {
        $category = Category::create([
            'name' => 'Perangkat IoT',
            'slug' => 'perangkat-iot',
        ]);
        $product = Product::create([
            'category_id' => $category->id,
            'title' => 'Sensor Suhu',
            'slug' => 'sensor-suhu',
            'description' => 'Sensor untuk pemantauan suhu.',
            'youtube_url' => null,
            'live_preview_url' => null,
        ]);

        $this->get(route('public.tefa.show', $product))
            ->assertOk()
            ->assertDontSee('id="product-video"', false)
            ->assertDontSee(__('public.tefa.live_preview'));
    }
}
