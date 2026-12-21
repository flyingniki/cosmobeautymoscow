<?php

namespace Tests\Feature;

use App\Filament\Pages\SiteSettings;
use App\Models\Booking;
use App\Models\Category;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_pages_render(): void
    {
        $this->get('/')->assertOk()->assertSee('Эльза Эдуардовна');
        $this->get('/price')->assertOk();
        $this->get('/contacts')->assertOk();
        $this->get('/procedures/peeling')->assertOk()->assertSee('Противопоказания');
        $this->get('/sitemap.xml')->assertOk()->assertSee('/procedures/laser', false);
    }

    public function test_unpublished_category_is_hidden(): void
    {
        Category::where('slug', 'laser')->update(['is_published' => false]);

        $this->get('/procedures/laser')->assertNotFound();
    }

    public function test_legacy_urls_redirect_permanently(): void
    {
        $this->get('/procedures/electro.php')->assertStatus(301)->assertRedirect('/procedures/electro');
        $this->get('/price.php')->assertStatus(301)->assertRedirect('/price');
    }

    public function test_booking_is_stored_and_validated(): void
    {
        $this->post('/booking', ['name' => 'Анна', 'phone' => '+7 915 000 00 00'])->assertRedirect();
        $this->assertDatabaseHas('bookings', ['name' => 'Анна', 'status' => 'new']);

        $this->post('/booking', ['name' => '', 'phone' => 'abc'])->assertSessionHasErrors(['name', 'phone']);
        $this->post('/booking', ['name' => 'Бот', 'phone' => '123456', 'website' => 'spam'])->assertSessionHasErrors('website');
        $this->assertSame(1, Booking::count());
    }

    public function test_admin_requires_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_admin_can_edit_site_settings(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(SiteSettings::class)
            ->fillForm(['phone_display' => '+7 900 111 22 33', 'hero_title' => "Новый\nзаголовок"])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->get('/')->assertSee('+7 900 111 22 33')->assertSee('Новый')->assertSee('заголовок');
        $this->get('/contacts')->assertSee('+7 900 111 22 33');
    }
}
