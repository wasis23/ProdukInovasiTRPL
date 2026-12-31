<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LanguageSwitchTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitor_can_switch_the_public_site_to_english(): void
    {
        $this->get(route('public.home'))
            ->assertOk()
            ->assertSee('<html lang="id">', false)
            ->assertSee('Project Mahasiswa');

        $this->from(route('public.home'))
            ->post(route('language.update'), ['locale' => 'en'])
            ->assertRedirect(route('public.home'))
            ->assertSessionHas('locale', 'en');

        $this->get(route('public.home'))
            ->assertOk()
            ->assertSee('<html lang="en">', false)
            ->assertSee('Welcome to')
            ->assertSee('Student Projects')
            ->assertSee('Choose language');

        $this->get(route('public.tentang'))
            ->assertOk()
            ->assertSee('Excellent Accreditation')
            ->assertSee('Our direction');
    }

    public function test_only_supported_languages_can_be_selected(): void
    {
        $this->from(route('public.home'))
            ->post(route('language.update'), ['locale' => 'fr'])
            ->assertSessionHasErrors('locale')
            ->assertSessionMissing('locale');
    }
}
