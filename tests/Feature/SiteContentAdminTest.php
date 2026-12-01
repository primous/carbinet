<?php

namespace Tests\Feature;

use App\Filament\Pages\ContenuSite;
use App\Models\User;
use App\Support\CabinetSettings;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SiteContentAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        CabinetSettings::flush();
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_only_super_admin_can_open_site_content_page(): void
    {
        $this->actingAs(User::factory()->superAdmin()->create())
            ->get('/admin/contenu-du-site')
            ->assertOk()
            ->assertSee('Contenu du site');

        $this->actingAs(User::factory()->collaborateur()->create())
            ->get('/admin/contenu-du-site')
            ->assertForbidden();
    }

    public function test_saved_settings_and_content_are_displayed_on_the_site(): void
    {
        $this->actingAs(User::factory()->superAdmin()->create());

        Livewire::test(ContenuSite::class)
            ->set('data.telephone', '+229 01 11 22 33 44')
            ->set('data.email_contact', 'bonjour@exemple.bj')
            ->set('data.faq.title', 'Questions des dirigeants')
            ->call('save')
            ->assertHasNoErrors();

        CabinetSettings::flush();

        $this->get('/contact')
            ->assertOk()
            ->assertSee('+229 01 11 22 33 44')
            ->assertSee('bonjour@exemple.bj');

        $this->get('/')
            ->assertOk()
            ->assertSee('Questions des dirigeants');
    }
}
