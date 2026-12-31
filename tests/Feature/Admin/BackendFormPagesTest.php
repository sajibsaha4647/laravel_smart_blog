<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class BackendFormPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
        $this->actingAs(User::factory()->create(['name' => 'Signed In Admin'])->assignRole('Super Admin'));
    }

    /**
     * @return array<string, array{string}>
     */
    public static function formPages(): array
    {
        return [
            'posts' => ['admin.posts.index'],
            'post form' => ['admin.posts.create'],
            'comments' => ['admin.comments.index'],
            'comment form' => ['admin.comments.edit'],
            'users' => ['admin.users.index'],
            'user form' => ['admin.users.create'],
            'roles' => ['admin.roles.index'],
            'role form' => ['admin.roles.create'],
            'settings' => ['admin.settings'],
        ];
    }

    #[DataProvider('formPages')]
    public function test_page_loads_with_a_plain_html_form(string $route): void
    {
        $this->get(route($route))
            ->assertOk()
            ->assertSee('type="submit"', false)
            ->assertDontSee('localStorage', false)
            ->assertDontSee('preventDefault', false)
            ->assertDontSee('Nadia Rahman');
    }
}
