<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_if_home_page_works_fine(): void
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);
        $response->assertViewIs('welcome');
        $response->assertSeeText('Laravel');
    }

}
