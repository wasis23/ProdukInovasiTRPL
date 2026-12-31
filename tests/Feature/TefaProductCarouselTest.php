<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TefaProductCarouselTest extends TestCase
{
    use RefreshDatabase;

    public function test_tefa_hero_slides_through_products_with_images(): void
    {
        $category = Category::create([
            'name' => 'Website',
            'slug' => 'website',
        ]);

        foreach (range(1, 6) as $number) {
            $product = Product::create([
                'category_id' => $category->id,
                'title' => "Produk Inovasi {$number}",
                'slug' => "produk-inovasi-{$number}",
                'description' => 'Produk inovasi mahasiswa.',
                'youtube_url' => '',
            ]);

            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => "products/produk-{$number}.png",
            ]);
        }

        $response = $this->get(route('public.tefa'))
            ->assertOk()
            ->assertSee(__('public.tefa.product_slides'))
            ->assertSee(__('public.tefa.featured_badge'))
            ->assertSee('Produk Inovasi 1')
            ->assertSee('storage/products/produk-1.png')
            ->assertSee(__('public.tefa.previous_slide'))
            ->assertSee(__('public.tefa.next_slide'));

        $this->assertSame(5, substr_count($response->getContent(), 'aria-roledescription="slide"'));
    }
}
