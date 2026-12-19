<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\InventoryItem;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    private const ROOMS = ['Resort View Room', 'Ocean View Room', 'Jimbaran Suite', 'Cliff Villa with Private Pool'];

    private const SUPPLEMENTS = [0, 6000, 29500, 92500];

    public function selection(Request $request, InventoryItem $item): View
    {
        abort_if(($request->routeIs('tour') && $item->type !== 'hotel') || ($request->routeIs('seats') && $item->type !== 'flight'), 404);
        $context = $request->validate(['room' => 'nullable|integer|between:0,3', 'fare' => 'nullable|integer|between:0,2', 'berth' => ['nullable', $item->type === 'train' ? 'regex:/^[UML][1-6]$/' : 'regex:/^[UL](10|[1-9])$/', 'not_in:U6,L8,M6'], 'coach' => 'nullable|in:B1,B2,B3,B4,B5', 'seat' => ['nullable', 'regex:/^(?:[1-3][0-9]|4[0-2])[ABCDEFGHJ]$/', 'not_in:11D,12C,14J'], 'departure' => 'nullable|date', 'return' => 'nullable|date|after_or_equal:departure', 'travellers' => 'nullable|integer|min:1|max:9']);
        $context += ['departure' => now()->addMonth()->toDateString(), 'travellers' => 1];

        $rooms = self::ROOMS;
        $supplements = self::SUPPLEMENTS;

        $alternatives = in_array($item->type, ['bus', 'train'], true)
            ? InventoryItem::query()->where('type', $item->type)->where('origin', $item->origin)
                ->where('destination', $item->destination)->whereKeyNot($item->id)->orderBy('price')->limit(2)->get()
            : collect();

        return view('bookings.selection', compact('item', 'context', 'rooms', 'supplements', 'alternatives'));
    }

    private function cabinForSeat(string $seat): int
    {
        $row = (int) $seat;

        return $row < 14 ? 2 : ($row < 20 ? 1 : 0);
    }

    private function subtotal(InventoryItem $item, array $data): int
    {
        if ($item->type === 'hotel') {
            $nights = empty($data['return']) ? 1 : (int) Carbon::parse($data['departure'])->diffInDays($data['return']);

            return ($item->price + self::SUPPLEMENTS[$data['room'] ?? 0]) * max(1, $nights) * (int) ceil($data['travellers'] / 2);
        }
        $factor = $item->type === 'flight' ? 1 + ($data['fare'] ?? 0) * 0.5 : 1;

        return (int) round($item->price * $factor) * $data['travellers'];
    }

    private function packageDates(InventoryItem $item, array $data): array
    {
        if ($item->type === 'package' && isset($item->meta['days'])) {
            $data['return'] = Carbon::parse($data['departure'])->addDays($item->meta['days'] - 1)->toDateString();
        }

        return $data;
    }

    public function checkout(Request $request, InventoryItem $item): View
    {
        $context = $request->validate([
            'options' => ['sometimes', 'array', 'max:4'],
            'options.*' => ['string', 'distinct', 'in:Meals,Baggage,Insurance,Transfers'],
            'departure' => ['nullable', 'date'],
            'return' => ['nullable', 'date', 'after_or_equal:departure'],
            'travellers' => ['nullable', 'integer', 'min:1', 'max:9'],
            'berth' => ['nullable', $item->type === 'train' ? 'regex:/^[UML][1-6]$/' : 'regex:/^[UL](10|[1-9])$/', 'not_in:U6,L8,M6'], 'coach' => 'nullable|in:B1,B2,B3,B4,B5', 'seat' => ['nullable', 'regex:/^(?:[1-3][0-9]|4[0-2])[ABCDEFGHJ]$/', 'not_in:11D,12C,14J'],
            'room' => ['nullable', 'integer', 'between:0,3'],
            'fare' => ['nullable', 'integer', 'between:0,2'],
        ]);

        $context += ['departure' => now()->addMonth()->toDateString(), 'return' => null, 'travellers' => 1, 'seat' => null];
        if ($item->type === 'flight' && $context['seat']) {
            $context['fare'] ??= $this->cabinForSeat($context['seat']);
            if ($this->cabinForSeat($context['seat']) !== (int) $context['fare']) {
                $context['seat'] = null;
            }
        }
        $options = $context['options'] ?? [];
        unset($context['options']);
        $context = $this->packageDates($item, $context);
        $subtotal = $this->subtotal($item, $context);

        $room = self::ROOMS[$context['room'] ?? 0];

        return view('bookings.checkout', compact('item', 'context', 'subtotal', 'room', 'options'));
    }

    public function store(Request $request, InventoryItem $item): RedirectResponse
    {
        $data = $request->validate([
            'contact_name' => ['required', 'string', 'max:120'],
            'contact_email' => ['required', 'email', 'max:160'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'departure' => ['required', 'date'],
            'return' => ['nullable', 'date', 'after_or_equal:departure'],
            'travellers' => ['required', 'integer', 'min:1', 'max:9'],
            'traveller_names' => ['required', 'array', 'min:1', 'max:9'],
            'traveller_names.*' => ['required', 'string', 'max:120'],
            'payment_method' => ['required', 'in:upi,card,pay_later,bank,wallet,emi'],
            'berth' => ['nullable', $item->type === 'train' ? 'regex:/^[UML][1-6]$/' : 'regex:/^[UL](10|[1-9])$/', 'not_in:U6,L8,M6'], 'coach' => 'nullable|in:B1,B2,B3,B4,B5', 'seat' => ['nullable', 'regex:/^(?:[1-3][0-9]|4[0-2])[ABCDEFGHJ]$/', 'not_in:11D,12C,14J'],
            'room' => ['nullable', 'integer', 'between:0,3'],
            'fare' => ['nullable', 'integer', 'between:0,2'],
            'promo' => 'nullable|string|max:20', 'extras' => 'nullable|array|max:4', 'extras.*' => 'distinct|in:Meals,Insurance,Baggage,Transfers', 'terms' => ['accepted'],
        ]);

        if ($item->type === 'flight' && ! empty($data['seat']) && $this->cabinForSeat($data['seat']) !== (int) ($data['fare'] ?? 0)) {
            throw ValidationException::withMessages(['seat' => 'Select a seat in your fare class.']);
        }
        $data = $this->packageDates($item, $data);
        abort_if(count($data['traveller_names']) !== (int) $data['travellers'], 422, 'Traveller details do not match the selected count.');
        abort_if($item->capacity < (int) $data['travellers'], 422, 'This option no longer has enough availability.');

        $booking = DB::transaction(function () use ($data, $item) {
            $reserved = InventoryItem::whereKey($item->id)->where('active', true)->where('capacity', '>=', $data['travellers'])->decrement('capacity', $data['travellers']);
            abort_unless($reserved, 422, 'This option is no longer available.');
            $base = $this->subtotal($item, $data);
            $promo = $data['promo'] ?? '';
            $discount = match ($item->type.':'.$promo) {
                'flight:FLY25' => min(5000, round($base * .25)),
                'flight:JAPAN10' => $item->destination === 'Tokyo' ? min(8000, round($base * .10)) : 0,
                'flight:TRAVEL15', 'hotel:STAY15' => round($base * .15),
                'hotel:HOTEL10' => min(5000, round($base * .10)),
                'hotel:RESORT15' => str_contains(strtolower($item->title), 'resort') ? round($base * .15) : 0,
                'package:HOLIDAY10' => min(10000, round($base * .10)),
                'train:TRAIN750' => min(750, round($base * .1)),
                'bus:BUS15' => round($base * .15),
                default => 0
            };
            $subtotal = $base - $discount + array_sum(array_intersect_key(['Meals' => 500, 'Insurance' => 1199, 'Baggage' => 2400, 'Transfers' => 2800], array_flip($data['extras'] ?? []))) * $data['travellers'];
            $tax = (int) round($subtotal * .05);
            $booking = Booking::create([
                'user_id' => auth()->id(),
                'inventory_item_id' => $item->id,
                'reference' => 'IY-'.now()->format('ymd').'-'.Str::upper(Str::random(6)),
                'status' => 'confirmed',
                'contact_name' => $data['contact_name'],
                'contact_email' => $data['contact_email'],
                'contact_phone' => $data['contact_phone'] ?? null,
                'travel_date' => $data['departure'],
                'return_date' => $data['return'] ?? null,
                'traveller_count' => $data['travellers'],
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $subtotal + $tax,
                'payment_method' => $data['payment_method'],
                'details' => ['discount' => $discount, 'promo' => $promo, 'coach' => $data['coach'] ?? null, 'berth' => $data['berth'] ?? null, 'extras' => $data['extras'] ?? [], 'room' => $item->type === 'hotel' ? self::ROOMS[$data['room'] ?? 0] : null, 'fare' => $data['fare'] ?? 0, 'seat' => $data['seat'] ?? null, 'product' => $item->title],
            ]);
            foreach ($data['traveller_names'] as $name) {
                $booking->travellers()->create(['name' => $name]);
            }

            return $booking;
        });

        $request->session()->put('booking_ids.'.$booking->reference, $booking->id);

        return redirect()->route('bookings.confirmation', $booking->reference);
    }

    public function confirmation(Request $request, string $reference): View
    {
        $booking = $this->accessibleBooking($request, $reference);

        return view('bookings.confirmation', compact('booking'));
    }

    public function trips(Request $request): View
    {
        $query = Booking::with(['item', 'travellers'])->latest();
        if (auth()->check()) {
            $query->where('user_id', auth()->id());
        } else {
            $query->whereIn('id', array_values($request->session()->get('booking_ids', [])));
        }

        return view('bookings.index', ['bookings' => $query->get()]);
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless((auth()->check() && $booking->user_id === auth()->id()) || in_array($booking->id, $request->session()->get('booking_ids', [])), 403);
        if ($booking->status === 'confirmed') {
            DB::transaction(function () use ($booking) {
                if (Booking::whereKey($booking->id)->where('status', 'confirmed')->update(['status' => 'cancelled'])) {
                    $booking->item?->increment('capacity', $booking->traveller_count);
                }
            });
        }

        return back()->with('status', 'Booking cancelled.');
    }

    private function accessibleBooking(Request $request, string $reference): Booking
    {
        $booking = Booking::with(['item', 'travellers'])->where('reference', $reference)->firstOrFail();
        abort_unless((auth()->check() && $booking->user_id === auth()->id()) || $request->session()->get('booking_ids.'.$reference) === $booking->id, 403);

        return $booking;
    }
}
