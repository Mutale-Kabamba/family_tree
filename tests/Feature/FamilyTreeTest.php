<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class FamilyTreeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    #[Test]
    public function public_family_tree_landing_page_loads()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Multi-Generational Family Tree');
        $response->assertSee('Arthur Vance');
    }

    #[Test]
    public function level_1_root_user_can_register()
    {
        $response = $this->post('/register', [
            'first_name' => 'Edward',
            'last_name' => 'Sterling',
            'email' => 'edward@family.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'gender' => 'male',
            'birth_date' => '1950-01-01',
            'bio' => 'New Root Ancestor',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('users', [
            'email' => 'edward@family.test',
            'generation_level' => 1,
        ]);
        $this->assertDatabaseHas('family_members', [
            'first_name' => 'Edward',
            'last_name' => 'Sterling',
            'generation_level' => 1,
        ]);
    }

    #[Test]
    public function level_1_user_can_provision_level_2_offspring()
    {
        $l1User = User::where('email', 'grandparent@family.test')->first();

        $response = $this->actingAs($l1User)->post('/dashboard/offspring', [
            'first_name' => 'Benjamin',
            'last_name' => 'Vance',
            'email' => 'benjamin@family.test',
            'gender' => 'male',
            'relationship_type' => 'biological',
            'birth_date' => '1975-05-05',
        ]);

        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'email' => 'benjamin@family.test',
            'generation_level' => 2,
        ]);

        $this->assertDatabaseHas('family_members', [
            'first_name' => 'Benjamin',
            'generation_level' => 2,
        ]);
    }

    #[Test]
    public function level_4_user_cannot_create_offspring()
    {
        $l4User = User::where('email', 'greatchild@family.test')->first();

        $response = $this->actingAs($l4User)->post('/dashboard/offspring', [
            'first_name' => 'Invalid',
            'last_name' => 'Child',
            'email' => 'invalid@family.test',
            'gender' => 'male',
            'relationship_type' => 'biological',
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('users', [
            'email' => 'invalid@family.test',
        ]);
    }
}
