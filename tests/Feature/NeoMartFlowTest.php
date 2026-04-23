<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NeoMartFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_storefront_pages_are_reachable(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')->assertOk();
        $this->get('/san-pham')->assertOk();
        $this->get('/gio-hang')->assertOk();
    }

    public function test_guest_is_redirected_away_from_admin_area(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/admin/orders')->assertRedirect('/dang-nhap');
    }

    public function test_seeded_admin_can_open_admin_orders(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::query()->where('email', 'trinhhoaia03@gmail.com')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/orders')
            ->assertOk()
            ->assertSee('Don hang can xu ly');
    }
}
