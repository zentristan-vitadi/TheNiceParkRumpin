<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TicketRequest;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(): View
    {
        $tickets = Ticket::latest()->paginate(10);

        return view('admin.tickets.index', compact('tickets'));
    }

    public function create(): View
    {
        $ticket = new Ticket(['is_active' => true]);

        return view('admin.tickets.create', compact('ticket'));
    }

    public function store(TicketRequest $request): RedirectResponse
    {
        Ticket::create($request->validated());

        return redirect()->route('admin.tickets.index')
            ->with('success', 'Jenis tiket berhasil ditambahkan.');
    }

    public function edit(Ticket $ticket): View
    {
        return view('admin.tickets.edit', compact('ticket'));
    }

    public function update(TicketRequest $request, Ticket $ticket): RedirectResponse
    {
        $ticket->update($request->validated());

        return redirect()->route('admin.tickets.index')
            ->with('success', 'Data tiket berhasil diperbarui.');
    }

    public function destroy(Ticket $ticket): RedirectResponse
    {
        $ticket->delete();

        return redirect()->route('admin.tickets.index')
            ->with('success', 'Tiket berhasil dihapus (soft delete).');
    }
}
