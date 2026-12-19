<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\TripPlan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PlannerController extends Controller
{
    private function stops(string $place): array
    {
        return match ($place) {
            'Japan' => ['Tokyo neighbourhoods by rail', 'Mount Fuji and Lake Kawaguchi', 'Kyoto temple gardens', 'A traditional tea ceremony in Gion', 'Osaka Castle and Dotonbori'],
            'France' => ['Paris and the Seine', 'Gardens of the Loire Valley', 'Provence villages', 'The French Riviera', 'Nice old town'],
            'Switzerland' => ['Zurich to Lucerne | Lakes & Landmarks', 'Lucerne to Interlaken | The Alps', 'Jungfraujoch Excursion', 'Interlaken to Zermatt', 'Matterhorn & Alpine Adventures'],
            'Tokyo' => ['Shibuya crossing', 'Senso-ji temple', 'Tokyo Tower', 'Shinjuku gardens', 'Ginza food walk'],
            'Bali' => ['Ubud rice terraces', 'A Balinese temple morning', 'Nusa islands by boat', 'Sunset along the southern coast'],
            default => Destination::where('name', $place)->first()?->highlights ?: ["Explore central $place", "Local food in $place", "A day trip from $place"],
        };
    }

    public function create(Request $request): View
    {
        $place = trim($request->string('destination')->toString()) ?: 'India';

        if (! $request->boolean('customize') && in_array(Str::slug($place), ['india', 'japan', 'france', 'indonesia', 'switzerland'], true)) {
            return view('voy.country', ['country' => Str::slug($place)]);
        }

        return view('planner.create', [
            'stops' => $this->stops($place),
            'destinations' => Destination::orderBy('name')->get(),
            'plans' => TripPlan::whereIn('id', array_values($request->session()->get('plan_ids', [])))->when(auth()->check(), fn ($q) => $q->orWhere('user_id', auth()->id()))->latest()->get(),
            'selected' => $place,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'destination' => ['required', 'string', 'max:100'],
            'days' => ['required', 'integer', 'min:2', 'max:21'],
            'budget' => ['required', 'integer', 'min:10000', 'max:10000000'],
            'prompt' => ['nullable', 'string', 'max:1000'],
            'pace' => ['required', 'in:relaxed,balanced,active'],
        ]);

        $highlights = $this->stops($data['destination']);
        $itinerary = collect(range(1, $data['days']))->map(function ($day) use ($data, $highlights) {
            $activity = $day === 1 ? 'Arrival, transfer and a relaxed orientation walk' : ($day === $data['days'] ? 'A slow final morning and departure' : ucfirst($highlights[($day - 2) % count($highlights)]));

            return ['day' => $day, 'title' => $activity, 'pace' => $data['pace']];
        })->all();

        $plan = TripPlan::create([
            'user_id' => auth()->id(),
            'title' => $data['destination'].' · '.$data['days'].' days',
            'destination' => $data['destination'],
            'days' => $data['days'],
            'budget' => $data['budget'],
            'prompt' => $data['prompt'] ?? null,
            'itinerary' => $itinerary,
            'share_token' => Str::random(32),
        ]);

        $request->session()->put('plan_ids.'.$plan->share_token, $plan->id);

        return redirect()->route('planner.show', $plan->share_token);
    }

    private function owned(Request $request, string $token): TripPlan
    {
        $plan = TripPlan::where('share_token', $token)->firstOrFail();
        abort_unless($plan->user_id !== null ? $plan->user_id === auth()->id() : in_array($plan->id, $request->session()->get('plan_ids', []), true), 403);

        return $plan;
    }

    public function update(Request $request, string $token): RedirectResponse
    {
        $plan = $this->owned($request, $token);
        $titles = $request->validate(['titles' => ['required', 'array', 'list', 'min:2', 'max:21'], 'titles.*' => ['required', 'string', 'max:240']])['titles'];
        $plan->days = count($titles);
        $plan->title = $plan->destination.' · '.$plan->days.' days';
        $plan->itinerary = collect($titles)->map(fn ($title, $index) => ['day' => $index + 1, 'title' => $title, 'pace' => $plan->itinerary[0]['pace']])->all();
        $plan->save();

        return back()->with('success', 'Plan updated.');
    }

    public function show(Request $request, string $token): View
    {
        $plan = $this->owned($request, $token);

        return view('planner.show', compact('plan'));
    }
}
