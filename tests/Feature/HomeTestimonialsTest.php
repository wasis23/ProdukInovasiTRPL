<?php

namespace Tests\Feature;

use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeTestimonialsTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_displays_testimonials_managed_in_admin(): void
    {
        Testimonial::create([
            'name' => 'Alumni TRPL',
            'profession' => 'Software Engineer',
            'content' => 'Pengalaman belajar yang berkesan.',
        ]);

        $this->get(route('public.home'))
            ->assertOk()
            ->assertSee('Suara Alumni TRPL')
            ->assertSee('Alumni TRPL')
            ->assertSee('Software Engineer')
            ->assertSee('Pengalaman belajar yang berkesan.');
    }
}
