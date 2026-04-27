<?php

namespace Tests\Feature\Categories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CategoryDeletingTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_guest_cannot_access_category_delete_page(): void
    {
        $category = Category::factory()->create();
        
        $response = $this->get("/categories/$category->id");

        $response->assertStatus(302)
            ->assertRedirect(route('login'));
    }
    /**
     * A basic feature test example.
     */
    public function test_category_deleted_successfully(): void
    {
        $category = Category::factory()->create();
        $response = $this->actingAs($this->user)->delete("/categories/$category->id");

        $response->assertStatus(302)
            ->assertRedirect(route('categories.index'))
            ->assertSessionHas('success', 'Category deleted successfully');

        $this->assertDatabaseMissing('categories', $category->toArray());
    }
}
