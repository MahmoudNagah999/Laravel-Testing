<?php

namespace Tests\Feature\Categories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CategoryShowingTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_guest_cannot_access_category_show_page(): void
    {
        $category = Category::factory()->create();
        
        $response = $this->get(route('categories.show', $category));

        $response->assertStatus(302)
            ->assertRedirect(route('login'));
    }

    /**
     * A basic feature test example.
     */
    public function test_check_category_show_page_contains_the_right_content(): void
    {
        $category = Category::factory()->create();

        $response = $this->actingAs($this->user)->get("/categories/$category->id");

        $response->assertStatus(200)
            ->assertViewIs('categories.show')
            ->assertViewHas('category', $category)
            ->assertSeeText($category->name)
            ->assertSeeText($category->description);
    }
}
