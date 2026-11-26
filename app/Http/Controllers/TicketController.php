<?php

namespace App\Http\Controllers;

use App\Models\SchoolPackage;
use App\Models\Ticket;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(): View
    {
        $tickets = Ticket::active()->get();
        $schoolPackages = SchoolPackage::active()->get();

        return view('tickets.index', compact('tickets', 'schoolPackages'));
    }

    public function show(Ticket $ticket): View
    {
        if (! $ticket->is_active) {
            abort(404, 'Tiket tidak tersedia.');
        }

        return view('tickets.show', compact('ticket'));
    }
}
