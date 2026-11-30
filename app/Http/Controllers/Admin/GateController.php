<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\TicketValidator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GateController extends Controller
{
    public function __construct(private TicketValidator $validator) {}

    public function index(): View
    {
        $today = Order::with(['items', 'schoolRequest'])->whereDate('used_at', today())->get();

        return view('admin.gate.index', [
            'orderCount' => $today->count(),
            'visitorCount' => $today->sum('visitor_count'),
        ]);
    }

    public function check(Request $request): JsonResponse
    {
        $data = $request->validate(['code' => ['required', 'string', 'max:50']]);
        $result = $this->validator->check($data['code']);

        if (! $result['valid']) {
            $this->validator->record($result, $request->user(), $data['code']);
        }

        return response()->json($this->payload($result));
    }

    public function confirm(Request $request): JsonResponse
    {
        $data = $request->validate(['code' => ['required', 'string', 'max:50']]);
        $result = $this->validator->confirm($data['code'], $request->user());

        return response()->json($this->payload($result));
    }

    public function entries(Request $request): View
    {
        $request->validate([
            'date' => ['nullable', 'date'],
            'q' => ['nullable', 'string', 'max:50'],
        ]);

        $date = $request->filled('date') ? $request->date('date') : today();

        $orders = Order::with(['items', 'schoolRequest', 'usedBy'])
            ->whereDate('used_at', $date)
            ->when($request->q, fn ($q, $v) => $q->where('booking_code', 'like', '%'.strtoupper(trim($v)).'%'))
            ->latest('used_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.gate.entries', compact('orders', 'date'));
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'note' => ['required', 'string', 'min:5', 'max:255'],
        ]);

        if (! $order->isUsed()) {
            return back()->with('error', 'Tiket ini belum tercatat masuk.');
        }

        $this->validator->cancelEntry($order, $request->user(), $data['note']);

        return back()->with('success', "Status masuk untuk {$order->booking_code} berhasil dibatalkan.");
    }

    /**
     * @param  array{valid: bool, code: string, message: string, order: Order|null}  $result
     * @return array{valid: bool, code: string, message: string, order: array<string, mixed>|null}
     */
    private function payload(array $result): array
    {
        return [
            'valid' => $result['valid'],
            'code' => $result['code'],
            'message' => $result['message'],
            'order' => $result['valid'] ? $this->validator->summary($result['order']) : null,
        ];
    }
}
