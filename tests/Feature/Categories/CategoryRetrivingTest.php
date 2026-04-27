<?php

namespace Tests\Feature\Categories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CategoryRetrivingTest extends TestCase
{
    use RefreshDatabase;
    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_guest_cannot_access_category_index_page(): void
    {
        $response = $this->get("/categories");

        $response->assertStatus(302)
            ->assertRedirect(route('login'));
    }

    public function test_check_category_index_page_open_successfully(): void
    {
        $response = $this->actingAs($this->user)->get("/categories");

        $response->assertStatus(200);
        $response->assertViewIs('categories.index');
    }

    public function test_check_if_categories_page_contain_categories(): void
    {
        Category::factory()->count(4)->create();

        $response = $this->actingAs($this->user)->get("/categories");
    
        $response->assertViewHas('categories', function($categories){
            return $categories->count() === 4;
        });
    }

     public function test_check_if_pagination_work_fine(): void
    {
        Category::factory()->count(15)->create();

        $response = $this->actingAs($this->user)->get("/categories");

        $response->assertViewHas('categories', function($categories){
            return $categories->count() === 10;
        });

        $response = $this->actingAs($this->user)->get("/categories?page=2");
        
        $response->assertViewHas('categories', function($categories){
            return $categories->count() === 5;
        });
    }
}
