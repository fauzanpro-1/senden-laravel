<?php

namespace Tests\Feature;

use Tests\TestCase;

class PageRoutesTest extends TestCase
{
    public function test_login_register_and_dashboard_pages_are_accessible(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Login ke Akun Anda');

        $this->get('/register')
            ->assertOk()
            ->assertSee('Buat Akun SENDEN');

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Pilih Layanan Pengiriman');

        $this->get('/')
            ->assertOk()
            ->assertSee('Login ke Akun Anda');
    }
}
