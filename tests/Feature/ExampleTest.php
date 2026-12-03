<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_beranda_mengarah_ke_katalog(): void
    {
        $this->get('/')->assertRedirect('/products');
    }

    public function test_katalog_dapat_dibuka_tamu(): void
    {
        $this->get('/products')->assertOk();
    }
}