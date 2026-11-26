<?php

namespace App\Services;

use App\Enums\DiscountType;
use App\Models\Discount;
use App\Models\Ticket;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class OrderCalculationService
{
    /**
     * @param  array<int, array{quantity: int, fast_lane_qty?: int}>  $ticketInputs
     * @return array{
     *     items: list<array{
     *         ticket_id: int,
     *         item_name: string,
     *         unit_price: float,
     *         quantity: int,
     *         fast_lane_qty: int,
     *         fast_lane_price: float,
     *         is_bonus: bool,
     *         line_subtotal: float
     *     }>,
     *     subtotal: float,
     *     discount: Discount|null,
     *     discount_id: int|null,
     *     discount_amount: float,
     *     total_amount: float,
     *     total_quantity: int
     * }
     */
    public function calculateGeneralOrder(array $ticketInputs, string|CarbonInterface $visitDate): array
    {
        $fastLanePrice = (float) config('park.fast_lane_price', 25000);
        $dateObj = $visitDate instanceof CarbonInterface ? $visitDate : Carbon::parse($visitDate);

        // Fetch all requested tickets from database
        $ticketIds = array_keys($ticketInputs);
        /** @var Collection<int, Ticket> $tickets */
        $tickets = Ticket::whereIn('id', $ticketIds)->where('is_active', true)->get()->keyBy('id');

        $items = [];
        $ticketSubtotalOnly = 0.0;
        $subtotal = 0.0;
        $totalQuantity = 0;

        foreach ($ticketInputs as $ticketId => $input) {
            $qty = (int) ($input['quantity'] ?? 0);
            if ($qty <= 0 || ! $tickets->has($ticketId)) {
                continue;
            }

            /** @var Ticket $ticket */
            $ticket = $tickets->get($ticketId);
            $fastLaneQty = min($qty, max(0, (int) ($input['fast_lane_qty'] ?? 0)));

            $unitPrice = (float) $ticket->price;
            $lineTicketSubtotal = $unitPrice * $qty;
            $lineFastLaneSubtotal = $fastLanePrice * $fastLaneQty;
            $lineSubtotal = $lineTicketSubtotal + $lineFastLaneSubtotal;

            $items[] = [
                'ticket_id' => $ticket->id,
                'item_name' => $ticket->name,
                'unit_price' => $unitPrice,
                'quantity' => $qty,
                'fast_lane_qty' => $fastLaneQty,
                'fast_lane_price' => $fastLanePrice,
                'is_bonus' => false,
                'line_subtotal' => $lineSubtotal,
            ];

            $ticketSubtotalOnly += $lineTicketSubtotal;
            $subtotal += $lineSubtotal;
            $totalQuantity += $qty;
        }

        // Calculate best discount
        $bestDiscount = null;
        $bestDiscountAmount = 0.0;
        $bonusItem = null;

        $availableDiscounts = Discount::validForDate($dateObj)->get();

        foreach ($availableDiscounts as $discount) {
            // Filter tickets applicable for this discount
            $matchingTicketItems = array_filter($items, function ($item) use ($discount) {
                return ! $discount->ticket_id || $item['ticket_id'] == $discount->ticket_id;
            });

            if (empty($matchingTicketItems)) {
                continue;
            }

            $matchingQty = array_sum(array_column($matchingTicketItems, 'quantity'));
            $matchingSubtotal = array_sum(array_map(function ($it) {
                return $it['unit_price'] * $it['quantity'];
            }, $matchingTicketItems));

            if ($discount->min_qty && $matchingQty < $discount->min_qty) {
                continue;
            }

            $calcDiscountAmount = 0.0;
            $candidateBonusItem = null;

            if ($discount->type === DiscountType::Percent) {
                $calcDiscountAmount = round(((float) $discount->value / 100) * $matchingSubtotal);
            } elseif ($discount->type === DiscountType::Fixed) {
                $calcDiscountAmount = min((float) $discount->value, $matchingSubtotal);
            } elseif ($discount->type === DiscountType::BuyXGetY) {
                $buyQty = (int) $discount->buy_qty;
                $freeQty = (int) $discount->free_qty;

                if ($buyQty > 0 && $matchingQty >= $buyQty) {
                    $multiplier = intdiv($matchingQty, $buyQty);
                    $bonusQty = $multiplier * $freeQty;

                    if ($bonusQty > 0) {
                        // Determine bonus ticket: specific ticket or cheapest matching ticket
                        if ($discount->ticket_id && $tickets->has($discount->ticket_id)) {
                            $bonusTicket = $tickets->get($discount->ticket_id);
                        } else {
                            // Find cheapest ticket in order
                            usort($matchingTicketItems, fn ($a, $b) => $a['unit_price'] <=> $b['unit_price']);
                            $cheapestItem = reset($matchingTicketItems);
                            $bonusTicket = $tickets->get($cheapestItem['ticket_id']);
                        }

                        $candidateBonusItem = [
                            'ticket_id' => $bonusTicket->id,
                            'item_name' => $bonusTicket->name.' (Bonus Promo)',
                            'unit_price' => 0.0,
                            'quantity' => $bonusQty,
                            'fast_lane_qty' => 0,
                            'fast_lane_price' => 0.0,
                            'is_bonus' => true,
                            'line_subtotal' => 0.0,
                        ];

                        $calcDiscountAmount = (float) $bonusTicket->price * $bonusQty;
                    }
                }
            }

            if ($calcDiscountAmount > $bestDiscountAmount) {
                $bestDiscountAmount = $calcDiscountAmount;
                $bestDiscount = $discount;
                $bonusItem = $candidateBonusItem;
            }
        }

        // Cap discount amount to ticket subtotal (cannot discount Fast Lane or exceed subtotal)
        $bestDiscountAmount = min($bestDiscountAmount, $ticketSubtotalOnly);

        if ($bonusItem !== null && $bestDiscount?->type === DiscountType::BuyXGetY) {
            $items[] = $bonusItem;
            // Bonus tickets do not reduce subtotal cash if unit_price is 0, so discount_amount is 0 or recorded value
            // As per PRD 4.6: "Tiket bonus dicatat sebagai baris order_items dengan unit_price = 0 dan is_bonus = true"
            // And "Total akhir tidak pernah kurang dari 0"
            $bestDiscountAmount = 0.0; // The bonus ticket itself is free with unit_price = 0
        }

        $totalAmount = max(0.0, $subtotal - $bestDiscountAmount);

        return [
            'items' => $items,
            'subtotal' => $subtotal,
            'discount' => $bestDiscount,
            'discount_id' => $bestDiscount?->id,
            'discount_amount' => $bestDiscountAmount,
            'total_amount' => $totalAmount,
            'total_quantity' => $totalQuantity,
        ];
    }

    public function generateBookingCode(): string
    {
        $date = Carbon::now()->format('Ymd');
        $random = strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));

        return "NPR-{$date}-{$random}";
    }
}
