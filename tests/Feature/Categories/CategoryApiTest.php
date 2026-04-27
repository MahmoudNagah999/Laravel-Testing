<?php

namespace Tests\Feature\Categories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CategoryApiTest extends TestCase
{
     use RefreshDatabase;
    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
    }

    public function authUser(): void
    {
        Sanctum::actingAs(User::factory()->create());
    }

    public function test_unauthenticated_user_cannot_access_category_index_api(): void
    {
        $response = $this->getJson('/api/categories');

        $response->assertStatus(401);
    }

    public function test_unauthenticated_user_cannot_access_store_category_api(): void
    {
        $category = Category::factory()->make();
        $response = $this->postJson('/api/categories', $category->toArray());

        $response->assertStatus(401);
    }

    public function test_unauthenticated_user_cannot_access_show_category_api(): void
    {
        $category = Category::factory()->create();
        $response = $this->getJson("/api/categories/{$category->id}");

        $response->assertStatus(401);
    }

    public function test_unauthenticated_user_cannot_access_update_category_api(): void
    {
        $category = Category::factory()->create();
        $updatedCategory = Category::factory()->make();
        $response = $this->patchJson("/api/categories/{$category->id}", $updatedCategory->toArray());

        $response->assertStatus(401);
    }

    public function test_unauthenticated_user_cannot_access_delete_category_api(): void
    {
        $category = Category::factory()->create();
        $response = $this->deleteJson("/api/categories/{$category->id}");

        $response->assertStatus(401);
    }

    /*************************************************************************************/
    public function test_list_categories_api(): void
    {
        Category::factory()->count(5)->create();
        $this->authUser();

        $response = $this->getJson('/api/categories');

        $response->assertStatus(200)->assertJsonCount(5, 'data');
    }

    public function test_create_category_api(): void
    {
        $category = Category::factory()->make();
        $this->authUser();

        $response = $this->postJson('/api/categories', $category->toArray());

        $response->assertStatus(201)->assertJsonFragment(['name' => $category->name]);
    }

    /*********************************** store validation *******************************/
    public function test_category_name_is_required ()
    {
        $category = ['description' => 'description test category'];
        $this->authUser();
        $response = $this->postJson('/api/categories', $category);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name']);

        $this->assertDatabaseMissing('categories', $category);     
    }

    public function test_category_name_must_be_at_least_3_characters_long ()
    {
        $category = ['name' => 'te', 'description' => 'description test category'];
        $this->authUser();
        $response = $this->postJson('/api/categories', $category);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name']);

        $this->assertDatabaseMissing('categories', $category);   
    }

    public function test_category_name_must_be_at_most_255_characters_long ()
    {
        $category = [
            'name' => str_repeat('a', 256), 
            'description' => 'description test category'
        ];

        $this->authUser();
        $response = $this->postJson('/api/categories', $category);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name']);

        $this->assertDatabaseMissing('categories', $category);   
    }

    public function test_category_description_is_optional ()
    {
        $category = ['name' => 'test category'];
        $this->authUser();
        $response = $this->postJson('/api/categories', $category);

       $response->assertStatus(201)
            ->assertJsonFragment(['name' => $category['name']]);

        $this->assertDatabaseHas('categories', $category);   
    }

    public function test_category_description_must_be_at_most_1000_characters_long ()
    {
        $category = [
            'name' => 'test category', 
            'description' => str_repeat('a', 1001)
        ];

        $this->authUser();
        $response = $this->postJson('/api/categories', $category);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['description']);

        $this->assertDatabaseMissing('categories', $category);   
    }
    /*************************************************************************************/


    public function test_show_category_api(): void
    {
        $category = Category::factory()->create();
        $this->authUser();

        $response = $this->getJson("/api/categories/{$category->id}");

        $response->assertStatus(200)
            ->assertJsonFragment(['name' => $category->name]);
    }

    public function test_update_category_api(): void
    {
        $category = Category::factory()->create();
        $updatedCategory = Category::factory()->make();
        $this->authUser();

        $response = $this->patchJson("/api/categories/{$category->id}", $updatedCategory->toArray());

        $response->assertStatus(200)
            ->assertJsonFragment(['name' => $updatedCategory->name]);
    }

    public function test_delete_category_api(): void
    {
        $category = Category::factory()->create();
        $this->authUser();

        $response = $this->deleteJson("/api/categories/{$category->id}");

        $response->assertStatus(204);
    }
}
