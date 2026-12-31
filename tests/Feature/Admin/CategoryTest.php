<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    private function signInAs(string $role): void
    {
        $this->actingAs(User::factory()->create()->assignRole($role));
    }

    public function test_index_passes_categories_matching_the_search_to_the_view(): void
    {
        $this->signInAs('Editor');
        Category::factory()->create(['name' => 'Mountains']);
        Category::factory()->create(['name' => 'Beaches']);

        $this->get(route('admin.categories.index'))
            ->assertOk()
            ->assertViewHas('categories', fn ($categories) => $categories->total() === 2);

        $this->get(route('admin.categories.index', ['search' => 'Mount']))
            ->assertOk()
            ->assertViewHas('categories', fn ($categories) => $categories->pluck('name')->all() === ['Mountains']);
    }

    public function test_editor_can_create_update_and_delete_a_category(): void
    {
        $this->signInAs('Editor');

        $this->post(route('admin.categories.store'), ['name' => 'Asia', 'slug' => 'asia', 'is_active' => '1'])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.categories.index'));
        $category = Category::where('slug', 'asia')->firstOrFail();

        $this->put(route('admin.categories.update', $category), ['name' => 'Asia Travel', 'slug' => 'asia'])
            ->assertSessionHasNoErrors();
        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Asia Travel', 'is_active' => false]);

        $this->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));
        $this->assertModelMissing($category);
    }

    public function test_add_and_edit_pages_load(): void
    {
        $this->signInAs('Editor');
        $category = Category::factory()->create();

        $this->get(route('admin.categories.create'))->assertOk()->assertSee('name="slug"', false);
        $this->get(route('admin.categories.edit', $category))->assertOk()->assertSee('name="slug"', false);
    }

    public function test_blank_slug_is_created_from_the_name(): void
    {
        $this->signInAs('Editor');

        $this->post(route('admin.categories.store'), ['name' => 'Travel Tips', 'slug' => '', 'is_active' => '1'])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('categories', ['name' => 'Travel Tips', 'slug' => 'travel-tips']);
    }

    public function test_update_rejects_a_slug_used_by_another_category(): void
    {
        $this->signInAs('Editor');
        Category::factory()->create(['slug' => 'asia']);
        $category = Category::factory()->create(['slug' => 'europe']);

        $this->put(route('admin.categories.update', $category), ['name' => 'Europe', 'slug' => 'asia'])
            ->assertSessionHasErrors('slug');

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'slug' => 'europe']);
    }

    public function test_author_cannot_open_categories(): void
    {
        $this->signInAs('Author');

        $this->get(route('admin.categories.index'))->assertForbidden();
    }
}
