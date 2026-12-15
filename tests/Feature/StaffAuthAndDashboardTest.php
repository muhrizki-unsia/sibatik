<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StaffAuthAndDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_tc08_guest_accessing_staff_dashboard_is_redirected_to_login(): void
    {
        $response = $this->get('/petugas/dashboard');

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_login_page_renders_and_public_registration_is_not_available(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Login Petugas IT')
            ->assertSee('Masuk');

        $this->get('/register')->assertNotFound();
    }

    public function test_staff_can_login_and_dashboard_counts_match_database(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->post('/login', [
            'email' => 'petugas@sibatik.test',
            'password' => 'petugas123',
        ]);

        $response->assertRedirect('/petugas/dashboard');
        $this->assertAuthenticated();

        $dashboard = $this->get('/petugas/dashboard');
        $dashboard->assertOk();
        $dashboard->assertSee('Dashboard Petugas IT');

        $dashboard->assertViewHas('totalTickets', Ticket::count());
        $dashboard->assertViewHas('statusCounts', [
            Ticket::STATUS_MENUNGGU => Ticket::where('status', Ticket::STATUS_MENUNGGU)->count(),
            Ticket::STATUS_DIPROSES => Ticket::where('status', Ticket::STATUS_DIPROSES)->count(),
            Ticket::STATUS_SELESAI => Ticket::where('status', Ticket::STATUS_SELESAI)->count(),
            Ticket::STATUS_DITOLAK => Ticket::where('status', Ticket::STATUS_DITOLAK)->count(),
        ]);

        $categoriesFromView = $dashboard->viewData('categories');
        $this->assertCount(6, $categoriesFromView);
        foreach ($categoriesFromView as $category) {
            $expected = Ticket::where('category_id', $category->id)->count();
            $this->assertSame($expected, (int) $category->tickets_count);
        }
    }

    public function test_staff_login_fails_with_wrong_password(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->from('/login')->post('/login', [
            'email' => 'petugas@sibatik.test',
            'password' => 'salah-password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }

    public function test_staff_login_validates_required_fields(): void
    {
        $response = $this->from('/login')->post('/login', [
            'email' => '',
            'password' => '',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors(['email', 'password']);
        $this->assertGuest();
    }

    public function test_authenticated_staff_visiting_login_is_redirected_to_dashboard(): void
    {
        $this->seed(DatabaseSeeder::class);
        $petugas = User::where('email', 'petugas@sibatik.test')->firstOrFail();

        $response = $this->actingAs($petugas)->get('/login');

        $response->assertRedirect('/petugas/dashboard');
    }

    public function test_staff_can_logout_and_loses_access_to_dashboard(): void
    {
        $this->seed(DatabaseSeeder::class);
        $petugas = User::where('email', 'petugas@sibatik.test')->firstOrFail();

        $logoutResponse = $this->actingAs($petugas)->post('/logout');

        $logoutResponse->assertRedirect('/login');
        $this->assertGuest();

        $this->get('/petugas/dashboard')->assertRedirect('/login');
    }

    public function test_new_public_ticket_appears_in_staff_dashboard_counts_and_recent_list(): void
    {
        $this->seed(DatabaseSeeder::class);
        $initialTotal = Ticket::count();
        $initialMenunggu = Ticket::where('status', Ticket::STATUS_MENUNGGU)->count();
        $category = Category::where('name', 'Komputer dan Laptop')->firstOrFail();

        $this->post('/tiket', [
            'reporter_name' => 'Bu Sari',
            'room' => 'Lab Komputer 1',
            'category_id' => $category->id,
            'description' => 'PC nomor 5 tidak menyala',
        ])->assertRedirect();

        $latestTicket = Ticket::latest('id')->firstOrFail();
        $petugas = User::where('email', 'petugas@sibatik.test')->firstOrFail();

        $dashboard = $this->actingAs($petugas)->get('/petugas/dashboard');
        $dashboard->assertOk();
        $dashboard->assertViewHas('totalTickets', $initialTotal + 1);
        $dashboard->assertSee($latestTicket->ticket_number);
        $dashboard->assertSee('Bu Sari');

        $statusCounts = $dashboard->viewData('statusCounts');
        $this->assertSame($initialMenunggu + 1, $statusCounts[Ticket::STATUS_MENUNGGU]);
    }
}
