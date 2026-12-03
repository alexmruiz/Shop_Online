<?php

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class LanguageSwitchTest extends TestCase
{
    #[Test]
    public function it_persists_spanish_and_redirects_to_the_catalog(): void
    {
        $response = $this
            ->withSession(['locale' => 'en'])
            ->get(route('setLang', ['locale' => 'es']));

        $response
            ->assertRedirect(route('start'))
            ->assertSessionHas('locale', 'es');

        $this->assertSame('es', app()->getLocale());
    }

    #[Test]
    public function it_persists_english_and_redirects_to_the_catalog(): void
    {
        $response = $this
            ->withSession(['locale' => 'es'])
            ->get(route('setLang', ['locale' => 'en']));

        $response
            ->assertRedirect(route('start'))
            ->assertSessionHas('locale', 'en');

        $this->assertSame('en', app()->getLocale());
    }
}
