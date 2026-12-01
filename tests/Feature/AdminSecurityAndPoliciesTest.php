<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSecurityAndPoliciesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/diagnostics')->assertRedirect('/admin/login');
        $this->get('/admin/rendez-vous')->assertRedirect('/admin/login');
        $this->get('/admin/utilisateurs')->assertRedirect('/admin/login');
    }

    public function test_inactive_user_cannot_access_admin_panel(): void
    {
        $inactive = User::factory()->superAdmin()->inactive()->create();

        $this->actingAs($inactive)
            ->get('/admin')
            ->assertStatus(403);
    }

    public function test_super_admin_can_access_all_admin_resources(): void
    {
        $admin = User::factory()->superAdmin()->create();

        $routes = [
            '/admin',
            '/admin/diagnostics',
            '/admin/rendez-vous',
            '/admin/piliers',
            '/admin/services',
            '/admin/articles',
            '/admin/messages',
            '/admin/parametres',
            '/admin/utilisateurs',
        ];

        foreach ($routes as $route) {
            $this->actingAs($admin)->get($route)->assertStatus(200);
        }
    }

    public function test_collaborateur_and_secretariat_permissions_are_enforced(): void
    {
        $collaborateur = User::factory()->collaborateur()->create();
        $secretariat = User::factory()->secretariat()->create();

        // Collaborateur : OK sur diagnostics, RDV, articles, services ; bloqué sur utilisateurs & paramètres
        $this->actingAs($collaborateur)->get('/admin/diagnostics')->assertStatus(200);
        $this->actingAs($collaborateur)->get('/admin/articles')->assertStatus(200);
        $this->actingAs($collaborateur)->get('/admin/utilisateurs')->assertStatus(403);
        $this->actingAs($collaborateur)->get('/admin/parametres')->assertStatus(403);

        // Secrétariat : OK sur RDV, messages, diagnostics ; bloqué sur articles, services, paramètres, utilisateurs
        $this->actingAs($secretariat)->get('/admin/rendez-vous')->assertStatus(200);
        $this->actingAs($secretariat)->get('/admin/messages')->assertStatus(200);
        $this->actingAs($secretariat)->get('/admin/diagnostics')->assertStatus(200);
        $this->actingAs($secretariat)->get('/admin/articles')->assertStatus(403);
        $this->actingAs($secretariat)->get('/admin/services')->assertStatus(403);
        $this->actingAs($secretariat)->get('/admin/parametres')->assertStatus(403);
        $this->actingAs($secretariat)->get('/admin/utilisateurs')->assertStatus(403);
    }
}
