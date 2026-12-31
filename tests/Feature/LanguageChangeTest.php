<?php

namespace Tests\Feature;

use Tests\TestCase;

class LanguageChangeTest extends TestCase
{
    public function test_changing_language_sets_locale_and_flash_notification(): void
    {
        $this->post(route('language.update'), ['locale' => 'en'])
            ->assertRedirect()
            ->assertSessionHas('locale', 'en')
            ->assertSessionHas('language_changed', 'en');
    }
}
