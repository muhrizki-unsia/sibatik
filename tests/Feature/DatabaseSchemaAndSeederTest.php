<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DatabaseSchemaAndSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_populates_categories_staff_and_sample_tickets(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('categories', 6);
        foreach (CategorySeeder::CATEGORIES as $name) {
            $this->assertDatabaseHas('categories', ['name' => $name]);
        }

        $petugas = User::where('email', 'petugas@sibatik.test')->first();
        $this->assertNotNull($petugas);
        $this->assertTrue(Hash::check('petugas123', $petugas->password));

        $this->assertGreaterThanOrEqual(10, Ticket::count());
        foreach (Ticket::STATUSES as $status) {
            $this->assertGreaterThan(0, Ticket::where('status', $status)->count());
        }

        foreach (Ticket::all() as $ticket) {
            $this->assertMatchesRegularExpression('/^TKT-\d{8}-[A-Z0-9]{4}$/', $ticket->ticket_number);
            $this->assertNotNull($ticket->category);
        }
    }

    public function test_eloquent_relationships_and_ticket_number_generator_work(): void
    {
        $this->seed(DatabaseSeeder::class);

        $category = Category::where('name', 'Komputer dan Laptop')->firstOrFail();
        $this->assertGreaterThan(0, $category->tickets()->count());

        $petugas = User::where('email', 'petugas@sibatik.test')->firstOrFail();
        $this->assertGreaterThan(0, $petugas->handledTickets()->count());

        $handledTicket = $petugas->handledTickets()->firstOrFail();
        $this->assertTrue($handledTicket->handler->is($petugas));

        $generated = Ticket::generateTicketNumber();
        $this->assertMatchesRegularExpression('/^TKT-\d{8}-[A-Z0-9]{4}$/', $generated);
    }
}
