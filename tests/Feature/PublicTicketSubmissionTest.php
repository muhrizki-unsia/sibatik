<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ticket;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicTicketSubmissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(CategorySeeder::class);
    }

    public function test_public_complaint_form_displays_without_login_and_lists_all_categories(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('SIBATIK');
        $response->assertSee('Kirim Pengaduan');

        foreach (CategorySeeder::CATEGORIES as $categoryName) {
            $response->assertSee($categoryName);
        }
    }

    public function test_tc01_valid_complaint_creates_menunggu_ticket_and_shows_success_page(): void
    {
        $category = Category::where('name', 'Komputer dan Laptop')->firstOrFail();

        $response = $this->post('/tiket', [
            'reporter_name' => 'Bu Sari',
            'room' => 'Lab Komputer 1',
            'category_id' => $category->id,
            'description' => 'PC nomor 5 tidak menyala',
            'reporter_contact' => '081200000999',
        ]);

        $this->assertDatabaseCount('tickets', 1);

        $ticket = Ticket::firstOrFail();
        $this->assertMatchesRegularExpression('/^TKT-\d{8}-[A-Z0-9]{4}$/', $ticket->ticket_number);
        $this->assertSame('Bu Sari', $ticket->reporter_name);
        $this->assertSame('Lab Komputer 1', $ticket->room);
        $this->assertSame($category->id, $ticket->category_id);
        $this->assertSame('PC nomor 5 tidak menyala', $ticket->description);
        $this->assertSame('081200000999', $ticket->reporter_contact);
        $this->assertSame(Ticket::STATUS_MENUNGGU, $ticket->status);
        $this->assertNull($ticket->handled_by);

        $response->assertRedirect(route('tickets.success', ['nomor' => $ticket->ticket_number]));

        $successResponse = $this->get(route('tickets.success', ['nomor' => $ticket->ticket_number]));
        $successResponse->assertOk();
        $successResponse->assertSee($ticket->ticket_number);
        $successResponse->assertSee('Komputer dan Laptop');
        $successResponse->assertSee('Menunggu');
        $successResponse->assertDontSee('081200000999');
    }

    public function test_tc02_missing_reporter_name_is_rejected_with_validation_error(): void
    {
        $category = Category::where('name', 'Komputer dan Laptop')->firstOrFail();

        $response = $this->from('/')->post('/tiket', [
            'reporter_name' => '',
            'room' => 'Lab Komputer 1',
            'category_id' => $category->id,
            'description' => 'PC nomor 5 tidak menyala',
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHasErrors(['reporter_name']);
        $this->assertDatabaseCount('tickets', 0);
    }

    public function test_missing_other_required_fields_are_rejected(): void
    {
        $response = $this->from('/')->post('/tiket', [
            'reporter_name' => '',
            'room' => '',
            'category_id' => '',
            'description' => '',
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHasErrors(['reporter_name', 'room', 'category_id', 'description']);
        $this->assertDatabaseCount('tickets', 0);
    }

    public function test_complaint_without_optional_contact_succeeds(): void
    {
        $category = Category::where('name', 'Jaringan dan Internet')->firstOrFail();

        $response = $this->post('/tiket', [
            'reporter_name' => 'Pak Budi',
            'room' => 'Ruang Guru',
            'category_id' => $category->id,
            'description' => 'Wi-Fi ruang guru tidak tersambung ke internet.',
            'reporter_contact' => '',
        ]);

        $this->assertDatabaseCount('tickets', 1);

        $ticket = Ticket::firstOrFail();
        $this->assertNull($ticket->reporter_contact);
        $this->assertSame(Ticket::STATUS_MENUNGGU, $ticket->status);
        $response->assertRedirect(route('tickets.success', ['nomor' => $ticket->ticket_number]));
    }

    public function test_invalid_category_is_rejected(): void
    {
        $response = $this->from('/')->post('/tiket', [
            'reporter_name' => 'Bu Sari',
            'room' => 'Lab Komputer 1',
            'category_id' => 9999,
            'description' => 'PC nomor 5 tidak menyala',
        ]);

        $response->assertRedirect('/');
        $response->assertSessionHasErrors(['category_id']);
        $this->assertDatabaseCount('tickets', 0);
    }

    public function test_success_page_returns_404_for_unknown_ticket_number(): void
    {
        $response = $this->get('/tiket/sukses/TKT-00000000-XXXX');

        $response->assertNotFound();
    }

    public function test_assets_use_https_when_behind_https_reverse_proxy(): void
    {
        $response = $this->withServerVariables([
            'HTTP_HOST' => 'sibatik.ts.net',
            'HTTP_X_FORWARDED_HOST' => 'sibatik.ts.net',
            'HTTP_X_FORWARDED_PROTO' => 'https',
            'HTTP_X_FORWARDED_PORT' => '443',
            'REMOTE_ADDR' => '127.0.0.1',
        ])->get('/');

        $response->assertOk();
        $response->assertSee('https://sibatik.ts.net/build/assets/', false);
    }
}
