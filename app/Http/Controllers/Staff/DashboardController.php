<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Ticket;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $rawStatusCounts = Ticket::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusCounts = [
            Ticket::STATUS_MENUNGGU => (int) ($rawStatusCounts[Ticket::STATUS_MENUNGGU] ?? 0),
            Ticket::STATUS_DIPROSES => (int) ($rawStatusCounts[Ticket::STATUS_DIPROSES] ?? 0),
            Ticket::STATUS_SELESAI => (int) ($rawStatusCounts[Ticket::STATUS_SELESAI] ?? 0),
            Ticket::STATUS_DITOLAK => (int) ($rawStatusCounts[Ticket::STATUS_DITOLAK] ?? 0),
        ];

        $totalTickets = array_sum($statusCounts);

        $categories = Category::query()
            ->withCount('tickets')
            ->orderBy('id')
            ->get();

        $recentTickets = Ticket::query()
            ->with('category')
            ->latest('created_at')
            ->latest('id')
            ->take(10)
            ->get();

        return view('staff.dashboard', compact(
            'totalTickets',
            'statusCounts',
            'categories',
            'recentTickets',
        ));
    }
}
