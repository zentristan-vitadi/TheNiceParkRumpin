<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DiscountRequest;
use App\Models\Discount;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DiscountController extends Controller
{
    public function index(): View
    {
        $discounts = Discount::with('ticket')->latest()->paginate(10);

        return view('admin.discounts.index', compact('discounts'));
    }

    public function create(): View
    {
        $discount = new Discount([
            'is_active' => true,
            'start_date' => Carbon::today(),
            'end_date' => Carbon::today()->addDays(30),
        ]);
        $tickets = Ticket::active()->get();

        return view('admin.discounts.create', compact('discount', 'tickets'));
    }

    public function store(DiscountRequest $request): RedirectResponse
    {
        Discount::create($request->validated());

        return redirect()->route('admin.discounts.index')
            ->with('success', 'Promo diskon berhasil ditambahkan.');
    }

    public function edit(Discount $discount): View
    {
        $tickets = Ticket::all();

        return view('admin.discounts.edit', compact('discount', 'tickets'));
    }

    public function update(DiscountRequest $request, Discount $discount): RedirectResponse
    {
        $discount->update($request->validated());

        return redirect()->route('admin.discounts.index')
            ->with('success', 'Data promo diskon berhasil diperbarui.');
    }

    public function destroy(Discount $discount): RedirectResponse
    {
        $discount->delete();

        return redirect()->route('admin.discounts.index')
            ->with('success', 'Promo diskon berhasil dihapus.');
    }
}
