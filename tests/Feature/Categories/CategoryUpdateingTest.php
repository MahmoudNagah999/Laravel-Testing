<?php

namespace Tests\Feature\Categories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CategoryUpdateingTest extends TestCase
{
   use RefreshDatabase;

    protected User $user;
    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_guest_cannot_access_category_edit_page(): void
    {
        $category = Category::factory()->create();
        
        $response = $this->get(route('categories.edit', $category));

        $response->assertStatus(302)
            ->assertRedirect(route('login'));
    }

    public function test_guest_cannot_update_category(): void
    {
        $category = Category::factory()->create();
        $updatedCategory = Category::factory()->make();
        
        $response = $this->patch(route('categories.update', $category), $updatedCategory->toArray());

        $response->assertStatus(302)
            ->assertRedirect(route('login'));
    }

    public function test_check_category_edit_page_open_successfully_and_show_correct_category_data(): void
    {
        $category = Category::factory()->create();

        $response = $this->actingAs($this->user)->get(route('categories.edit', $category));

        $response->assertStatus(200)
            ->assertViewIs('categories.edit')
            ->assertViewHas('category', $category)
            ->assertSee($category->name)
            ->assertSee($category->description);
    }

    public function test_category_updated ()
    {
        $category = Category::factory()->create();
        $updatedCategory = Category::factory()->make();

        $response = $this->actingAs($this->user)
            ->patch("/categories/$category->id", $updatedCategory->toArray());

        $response->assertStatus(302)
            ->assertRedirect(route('categories.index'))
            ->assertSessionHas('success', 'Category updated successfully');

        $this->assertDatabaseMissing('categories', $category->toArray());
        $this->assertDatabaseHas('categories', $updatedCategory->toArray());
    }

    public function test_category_name_is_required ()
    {
        $category = Category::factory()->create();
        $updatedCategory = Category::factory()->make(['name' => '']);

        $response = $this->actingAs($this->user)
            ->patch("/categories/$category->id", $updatedCategory->toArray());

        $response->assertStatus(302)
            ->assertSessionHasErrors('name', 'The name field is required.');

        $this->assertDatabaseMissing('categories', $updatedCategory->toArray());     
    }

    public function test_category_name_must_be_at_least_3_characters_long ()
    {
        $category = Category::factory()->create();
        $updatedCategory = Category::factory()->make(['name' => 'te']);

        $response = $this->actingAs($this->user)
            ->patch("/categories/$category->id", $updatedCategory->toArray());

        $response->assertStatus(302)
            ->assertSessionHasErrors('name');

        $this->assertDatabaseMissing('categories', $updatedCategory->toArray());   
    }

    public function test_category_name_must_be_at_most_255_characters_long ()
    {
        $category = Category::factory()->create();
        $updatedCategory = Category::factory()->make(['name' => str_repeat('a', 256)]);

        $response = $this->actingAs($this->user)
            ->patch("/categories/$category->id", $updatedCategory->toArray());

        $response->assertStatus(302)
            ->assertSessionHasErrors('name');

        $this->assertDatabaseMissing('categories', $updatedCategory->toArray());   
    }

    public function test_category_description_is_optional ()
    {
        $category = Category::factory()->create();
        $updatedCategory = ['name' => 'test category'];

        $response = $this->actingAs($this->user)
            ->patch("/categories/$category->id", $updatedCategory);

       $response->assertStatus(302)
            ->assertRedirect(route('categories.index'))
            ->assertSessionHas('success', 'Category updated successfully');

        $this->assertDatabaseHas('categories', $updatedCategory);   
    }

    public function test_category_description_must_be_at_most_1000_characters_long ()
    {
        $category = Category::factory()->create();
        $updatedCategory = Category::factory()->make(['description' => str_repeat('a', 1001)]);

        $response = $this->actingAs($this->user)
            ->patch("/categories/$category->id", $updatedCategory->toArray());

        $response->assertStatus(302)
            ->assertSessionHasErrors('description');

        $this->assertDatabaseMissing('categories', $updatedCategory->toArray());   
    }
}
