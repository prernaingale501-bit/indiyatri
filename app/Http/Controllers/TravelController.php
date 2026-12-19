<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\InventoryItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TravelController extends Controller
{
    public function home(): View
    {
        return view('home', [
            'globeDestinations' => Destination::orderBy('name')->get(),
        ]);
    }

    public function homeWithGlobe(): View
    {
        return $this->home();
    }

    public function explore(): View
    {
        return view('journey.index', ['scene' => 1, 'destinations' => Destination::orderBy('name')->get()]);
    }

    public function destination(Destination $destination): View
    {
        if ($destination->slug === 'japan') {
            $scene = match (request('view')) {
                'island' => 3, 'heritage' => 4, 'itinerary' => 5, 'discover' => 6, default => 2
            };

            return view('journey.index', compact('scene', 'destination'));
        }

        if (in_array($destination->slug, ['india', 'switzerland', 'indonesia'])) {
            return view('voy.country', ['country' => $destination->slug]);
        }

        return view('destinations.show', [
            'destination' => $destination,
            'experiences' => $destination->inventoryItems()->where('type', 'experience')->get(),
            'stays' => $destination->inventoryItems()->where('type', 'hotel')->limit(3)->get(),
            'packages' => $destination->inventoryItems()->where('type', 'package')->limit(3)->get(),
        ]);
    }

    public function search(Request $request): View
    {
        $mode = $request->route('mode') ?? $request->input('type', 'flight');
        $request->mergeIfMissing(['type' => $mode, 'origin' => in_array($mode, ['flight', 'train', 'bus']) ? 'Delhi' : '', 'destination' => match ($mode) {
            'hotel' => 'Bali','bus' => 'Manali','train' => 'Mumbai','package' => 'Greece','experience' => 'Bali','flight' => 'London','transfer' => 'Dubai',default => 'India'
        }, 'departure' => now()->addMonth()->toDateString(), 'travellers' => 1]);
        $data = $request->validate([
            'type' => ['required', 'in:flight,hotel,package,train,bus,experience,transfer'],
            'origin' => ['nullable', 'string', 'max:100'],
            'destination' => ['required', 'string', 'max:100'],
            'departure' => ['required', 'date'],
            'return' => ['nullable', 'date', 'after_or_equal:departure'],
            'travellers' => ['required', 'integer', 'min:1', 'max:9'],
        ]);

        foreach (['origin', 'destination'] as $field) {
            $data[$field] = preg_replace('/\\s*\\([A-Z]{3}\\)$/', '', $data[$field] ?? '');
            if ($data[$field] === 'New Delhi') {
                $data[$field] = 'Delhi';
            }
        }
        $query = InventoryItem::with('destinationRecord')->where('active', true)->where('capacity', '>=', $data['travellers'])->where('type', $data['type']);
        $query->where(function ($builder) use ($data) {
            $builder->where('destination', 'like', '%'.$data['destination'].'%')
                ->orWhereHas('destinationRecord', fn ($q) => $q->where('name', 'like', '%'.$data['destination'].'%'));
        });
        if (! empty($data['origin'])) {
            $query->where(function ($builder) use ($data) {
                $builder->whereNull('origin')->orWhere('origin', 'like', '%'.$data['origin'].'%');
            });
        }

        if ($data['type'] === 'hotel') {
            match ($request->input('stay')) {
                'Villas' => $query->whereIn('title', ['The Amala Seminyak', 'Mandapa, a Ritz-Carlton Reserve', 'The Haven Canggu']),
                'Resorts' => $query->where('title', 'like', '%Resort%'),
                default => null
            };
        }
        $sort = $request->string('sort')->toString();
        $sort === 'price_desc' ? $query->orderByDesc('price') : $query->orderBy('price');

        return view('search.results', [
            'items' => $query->paginate(in_array($data['type'], ['hotel', 'flight']) ? 5 : 8)->withQueryString(),
            'search' => $data,
        ]);
    }

    public function offers(): View
    {
        return view('offers');
    }

    public function support(): View
    {
        return view('support');
    }

    public function enquiry(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => 'required|email|max:160', 'subject' => 'required|string|max:100', 'message' => 'nullable|string|max:1500']);
        Storage::disk('local')->put('requests/'.Str::uuid().'.json', json_encode($data));

        return back()->with('status', 'Request saved locally. No email was sent.');
    }
}
