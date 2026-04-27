<?php

namespace Tests\Feature\Categories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CategoryCreatingTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_guest_cannot_access_category_create_page(): void
    {
        $response = $this->get(route('categories.create'));

        $response->assertStatus(302)
            ->assertRedirect(route('login'));
    }

    public function test_guest_cannot_store_category(): void
    {
        $category = Category::factory()->make();
        
        $response = $this->post(route('categories.store'), $category->toArray());

        $response->assertStatus(302)
            ->assertRedirect(route('login'));
    }

    /**
     * A basic feature test example.
     */
    public function test_check_category_create_page_open_successfully(): void
    {
        $response = $this->actingAs($this->user)->get(route('categories.create'));

        $response->assertStatus(200);
        $response->assertViewIs('categories.create');
        $response->assertSeeText('Name');
        $response->assertSeeText('Description');
    }

    public function test_category_created ()
    {
        $category = Category::factory()->make();

        $response = $this->actingAs($this->user)->post('/categories',  $category->toArray());

        $response->assertStatus(302)
            ->assertRedirect(route('categories.index'))
            ->assertSessionHas('success', 'Category created successfully');

        $this->assertDatabaseHas('categories', $category->toArray());
        
    }

    public function test_category_name_is_required ()
    {
        $category = ['description' => 'description test category'];

        $response = $this->actingAs($this->user)->post('/categories', $category);

        $response->assertStatus(302)
            ->assertSessionHasErrors('name', 'The name field is required.');

        $this->assertDatabaseMissing('categories', $category);     
    }

    public function test_category_name_must_be_at_least_3_characters_long ()
    {
        $category = ['name' => 'te', 'description' => 'description test category'];

        $response = $this->actingAs($this->user)->post('/categories', $category);

        $response->assertStatus(302)
            ->assertSessionHasErrors('name');

        $this->assertDatabaseMissing('categories', $category);   
    }

    public function test_category_name_must_be_at_most_255_characters_long ()
    {
        $category = [
            'name' => str_repeat('a', 256), 
            'description' => 'description test category'
        ];

        $response = $this->actingAs($this->user)->post('/categories', $category);

        $response->assertStatus(302)
            ->assertSessionHasErrors('name');

        $this->assertDatabaseMissing('categories', $category);   
    }

    public function test_category_description_is_optional ()
    {
        $category = ['name' => 'test category'];

        $response = $this->actingAs($this->user)->post('/categories', $category);

       $response->assertStatus(302)
            ->assertRedirect(route('categories.index'))
            ->assertSessionHas('success', 'Category created successfully');

        $this->assertDatabaseHas('categories', $category);   
    }

    public function test_category_description_must_be_at_most_1000_characters_long ()
    {
        $category = [
            'name' => 'test category', 
            'description' => str_repeat('a', 1001)
        ];

        $response = $this->actingAs($this->user)->post('/categories', $category);

        $response->assertStatus(302)
            ->assertSessionHasErrors('description');

        $this->assertDatabaseMissing('categories', $category);   
    }
}
