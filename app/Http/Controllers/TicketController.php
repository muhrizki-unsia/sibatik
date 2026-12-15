<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketRequest;
use App\Models\Category;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function create(): View
    {
        $categories = Category::orderBy('id')->get();

        return view('tickets.create', compact('categories'));
    }

    public function store(StoreTicketRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $ticket = Ticket::create([
            'ticket_number' => Ticket::generateTicketNumber(),
            'category_id' => $validated['category_id'],
            'reporter_name' => $validated['reporter_name'],
            'room' => $validated['room'],
            'reporter_contact' => filled($validated['reporter_contact'] ?? null)
                ? $validated['reporter_contact']
                : null,
            'description' => $validated['description'],
            'status' => Ticket::STATUS_MENUNGGU,
        ]);

        return redirect()->route('tickets.success', ['nomor' => $ticket->ticket_number]);
    }

    public function success(string $nomor): View
    {
        $ticket = Ticket::with('category')
            ->where('ticket_number', $nomor)
            ->firstOrFail();

        return view('tickets.success', compact('ticket'));
    }
}
