@extends('layouts.voy')
@section('hero')
<x-pano photo="matterhorn" title="My Trips" tag="Your travel dashboard" desc="Your journeys, bookings and travel plans, all in one place.">
    <x-slot:actions>
        <div class="vrow trip-hero-stats">
            <span><x-glyph name="CalendarDays"/><b>{{ $bookings->isEmpty()?2:$bookings->filter(fn($b)=>$b->status==='confirmed'&&$b->travel_date->gte(today()))->count() }}</b> Upcoming</span>
            <span><x-glyph name="CircleCheck"/><b>{{ $bookings->where('status','confirmed')->count() }}</b> Confirmed</span>
            <span><x-glyph name="Heart"/><b>{{ $bookings->isEmpty()?3:0 }}</b> Saved trips</span>
            <span><x-glyph name="Bell"/> Travel updates</span>
        </div>
    </x-slot:actions>
</x-pano>
@endsection
@section('content')
@php
    [$upcoming,$past]=$bookings->partition(fn($b)=>$b->status==='confirmed'&&$b->travel_date->gte(today()));
    $sampleMode=$bookings->isEmpty();
    $sampleStart=today()->addMonths(2)->startOfWeek();
    $sampleEnd=$sampleStart->copy()->addDays(6);
    $sampleTrips=[
        ['title'=>'India Heritage Journey','place'=>'Delhi · Agra · Jaipur','image'=>'travel/taj.jpg','start'=>$sampleStart,'end'=>$sampleEnd,'people'=>'2 Adults','tag'=>'Sample itinerary'],
        ['title'=>'Swiss Alpine Escape','place'=>'Zurich · Lucerne · Interlaken','image'=>'travel/alps.jpg','start'=>$sampleStart->copy()->addMonths(3),'end'=>$sampleStart->copy()->addMonths(3)->addDays(5),'people'=>'2 Adults','tag'=>'Sample itinerary'],
    ];
    $samplePast=['title'=>'Bali Island Getaway','place'=>'Ubud · Seminyak · Nusa Dua','image'=>'travel/balipool.jpg','start'=>today()->subMonths(3),'end'=>today()->subMonths(3)->addDays(5),'people'=>'2 Adults','tag'=>'Past sample trip'];
    $sampleSaved=[['title'=>'India · Heritage Trail','image'=>'travel/taj.jpg','duration'=>'7 Days · Oct'],['title'=>'Switzerland · Scenic Explorer','image'=>'travel/matterhorn.jpg','duration'=>'6 Days · Sep'],['title'=>'Bali · Island Retreat','image'=>'travel/balipool.jpg','duration'=>'5 Days · Nov']];
    $days=[['Arrive in Delhi','Airport transfer, check in and explore Old Delhi.','travel/delhi.jpg'],['Delhi to Agra','Visit the Taj Mahal and Agra Fort.','travel/taj.jpg'],['Agra to Jaipur','Travel to Jaipur and visit the City Palace.','travel/jaipur.jpg'],['Jaipur Sightseeing','Explore Amber Fort, Hawa Mahal and local markets.','travel/jaipur.jpg'],['Jaipur to Mumbai','Fly to Mumbai and walk along Marine Drive.','travel/mumbai.jpg'],['Mumbai City Tour','Visit the Gateway of India and Colaba.','travel/india.jpg'],['Departure from Mumbai','Last-minute shopping and airport transfer.','travel/mumbai.jpg']];
@endphp

<div class="mytrips-page">
    <nav class="vtabs trip-tabs" aria-label="Trip categories">
        <button class="vactive" data-filterby="Upcoming">Upcoming Trips ({{ $sampleMode?2:$upcoming->count() }})</button>
        <button data-filterby="Past">Past Trips ({{ $sampleMode?1:$past->count() }})</button>
        <button data-filterby="Saved">Saved Trips ({{ $sampleMode?3:0 }})</button>
    </nav>

    <section data-section="Upcoming" class="trip-panel">
        @if($sampleMode)
            <div class="trip-feature">
                <article class="trip-featured" style="--trip-image:url('/images/travel/taj.jpg')">
                    <span class="trip-badge"><x-glyph name="Plane"/> Sample itinerary</span>
                    <h2>India Heritage Journey</h2>
                    <p>Delhi · Agra · Jaipur</p>
                    <div class="trip-meta"><span><x-glyph name="CalendarDays"/> {{ $sampleStart->format('d M Y') }} – {{ $sampleEnd->format('d M Y') }}</span><span><x-glyph name="Users"/> 2 Adults</span></div>
                    <a class="vbtn ghost" href="/country/india">View India itinerary →</a>
                </article>
                <aside class="vbox next-departure">
                    <h2><x-glyph name="Plane"/> Next Departure</h2>
                    <strong>{{ $sampleStart->format('D, d M Y') }}</strong>
                    <p>Delhi <b>→</b> Agra<br><small>Sample itinerary · 7 days</small></p>
                    <a class="vbtn" href="/flights">Explore flights →</a>
                </aside>
            </div>
            <div class="trip-progress" aria-label="Example trip progress">
                @foreach(['Planned','Bookings','Documents','Check-in','Travel','Complete'] as $index=>$label)
                    <div class="{{ $index<2?'is-complete':'' }}"><i>{{ $index<2?'✓':$index+1 }}</i><b>{{ $label }}</b><small>{{ $index===0?'Ready to plan':($index===1?'Example only':'Upcoming') }}</small></div>
                @endforeach
            </div>
            <article class="trip-upcoming-secondary">
                <img src="/images/{{ $sampleTrips[1]['image'] }}" alt="Swiss Alpine Escape" loading="lazy">
                <div><small>ANOTHER SAMPLE PLAN</small><h2>{{ $sampleTrips[1]['title'] }}</h2><p>{{ $sampleTrips[1]['place'] }}</p><span><x-glyph name="CalendarDays"/> {{ $sampleTrips[1]['start']->format('d M Y') }} – {{ $sampleTrips[1]['end']->format('d M Y') }} · {{ $sampleTrips[1]['people'] }}</span></div>
                <a class="vbtn pale" href="/country/switzerland">Explore Switzerland →</a>
            </article>
        @else
            @forelse($upcoming as $booking)
                <div class="trip-feature">
                    <article class="trip-featured" style="--trip-image:url('/images/{{ match($booking->item?->type){'flight'=>'travel/cumulus.jpg','bus'=>'travel/bushero.jpg','train'=>'travel/trainhero.jpg',default=>ltrim($booking->item?->image??'travel/fujilake.jpg','/')} }}')">
                        <span class="trip-badge"><x-glyph name="Plane"/> {{ ucfirst($booking->status) }}</span>
                        <h2>{{ $booking->item?->title??'Your trip' }}</h2>
                        <p>{{ $booking->item?->origin }}{{ $booking->item?->origin?' → ':'' }}{{ $booking->item?->destination }}</p>
                        <div class="trip-meta"><span><x-glyph name="CalendarDays"/> {{ $booking->travel_date->format('d M Y') }}{{ $booking->return_date?' – '.$booking->return_date->format('d M Y'):'' }}</span><span><x-glyph name="Users"/> {{ $booking->traveller_count }} travellers</span></div>
                        <a class="vbtn ghost" href="/confirmation/{{ $booking->reference }}">View Trip Details →</a>
                    </article>
                    <aside class="vbox next-departure"><h2><x-glyph name="Plane"/> Booking Summary</h2><strong>{{ $booking->reference }}</strong><p>{{ $booking->item?->destination }}<br><small>{{ $booking->travellers->pluck('name')->join(', ') }}</small></p><a class="vbtn" href="/confirmation/{{ $booking->reference }}">Open booking →</a></aside>
                </div>
            @empty
                <div class="vbox trip-empty"><h2>No upcoming bookings yet</h2><p>Start planning a trip and your confirmed bookings will appear here.</p><a class="vbtn" href="/countries">Explore destinations →</a></div>
            @endforelse
        @endif
    </section>

    <section data-section="Past" class="trip-panel" hidden>
        @if($sampleMode)
            <article class="trip-past-card"><img src="/images/{{ $samplePast['image'] }}" alt="Bali island getaway" loading="lazy"><div><span class="trip-badge muted">Past sample trip</span><h2>{{ $samplePast['title'] }}</h2><p>{{ $samplePast['place'] }}</p><small>{{ $samplePast['start']->format('d M Y') }} – {{ $samplePast['end']->format('d M Y') }} · {{ $samplePast['people'] }}</small></div><a class="vbtn pale" href="/country/indonesia">Explore Bali again →</a></article>
        @else
            @forelse($past as $booking)
                <article class="trip-past-card"><img src="/images/{{ ltrim($booking->item?->image??'travel/fujilake.jpg','/') }}" alt="{{ $booking->item?->destination??'Trip' }}" loading="lazy"><div><span class="trip-badge muted">{{ ucfirst($booking->status) }}</span><h2>{{ $booking->item?->title??'Trip' }}</h2><p>{{ $booking->item?->destination }}</p><small>{{ $booking->travel_date->format('d M Y') }}{{ $booking->return_date?' – '.$booking->return_date->format('d M Y'):'' }} · {{ $booking->traveller_count }} travellers</small></div><a class="vbtn pale" href="/confirmation/{{ $booking->reference }}">View details →</a></article>
            @empty
                <div class="vbox trip-empty"><h2>No past trips yet</h2><p>Your completed journeys will be listed here.</p></div>
            @endforelse
        @endif
    </section>

    <section data-section="Saved" class="trip-panel vbox" hidden>
        <div class="trip-section-heading"><div><h2>Saved Trips</h2><p>Ideas to come back to when you are ready.</p></div><a href="/countries">Explore destinations →</a></div>
        @if($sampleMode)
            <div class="vgrid trip-saved-grid" style="--n:3">
                @foreach($sampleSaved as $saved)
                    <a class="trip-saved-card" href="{{ $loop->first?'/country/india':($loop->iteration===2?'/country/switzerland':'/country/indonesia') }}" style="--trip-image:url('/images/{{ $saved['image'] }}')"><span><b>{{ $saved['title'] }}</b><small>{{ $saved['duration'] }} · Sample idea</small></span><i>♡</i></a>
                @endforeach
            </div>
        @else
            <p>No saved trips yet. Use the heart on a destination to save it here.</p><a class="vbtn pale" href="/countries">Explore destinations →</a>
        @endif
    </section>

    <div class="trip-dashboard-grid">
        <section class="vbox itinerary-overview">
            <div class="trip-section-heading"><div><h2>Itinerary Overview</h2><p>{{ $sampleMode?'India sample itinerary · 7 days':'Your upcoming travel plans' }}</p></div><a href="/country/india">Full itinerary →</a></div>
            @foreach($days as $index=>$day)
                <article class="trip-day"><i>{{ $index+1 }}</i><img src="/images/{{ $day[2] }}" alt="{{ $day[0] }}" loading="lazy"><div><small>Day {{ $index+1 }}</small><b>{{ $day[0] }}</b><p>{{ $day[1] }}</p></div><x-glyph name="ChevronRight"/></article>
            @endforeach
        </section>
        <div class="trip-side-grid">
            <section class="vbox"><h2><x-glyph name="FileText"/> Travel Documents</h2><div class="trip-info-row"><x-glyph name="BookOpen"/><span><b>Passport</b><small>Check validity before departure</small></span><b class="status-pill">Review</b></div><div class="trip-info-row"><x-glyph name="FileCheck2"/><span><b>Visa guidance</b><small>Destination entry information</small></span><a href="/visa">View →</a></div><a class="vbtn pale" href="/visa">Open document checklist →</a></section>
            <section class="vbox"><h2><x-glyph name="BriefcaseBusiness"/> Booking Management</h2>@foreach(['Plane'=>'Flights','BedDouble'=>'Hotels','TrainFront'=>'Trains','Bus'=>'Buses'] as $icon=>$label)<a class="trip-info-row" href="/{{ strtolower($label) }}"><x-glyph :name="$icon"/><span><b>{{ $label }}</b><small>Search and manage {{ strtolower($label) }}</small></span><x-glyph name="ChevronRight"/></a>@endforeach</section>
            <section class="vbox"><h2><x-glyph name="Radio"/> Live Updates</h2><div class="trip-info-row"><x-glyph name="Plane"/><span><b>Flight status</b><small>No live booking linked</small></span><b class="status-pill">Sample</b></div><div class="trip-info-row"><x-glyph name="CloudSun"/><span><b>Destination weather</b><small>Check closer to travel</small></span></div><div class="trip-info-row"><x-glyph name="Bell"/><span><b>Travel alerts</b><small>Notifications are ready</small></span></div></section>
        </div>
    </div>

    <section class="trip-cta"><div><small>YOUR NEXT ADVENTURE</small><h2>Keep exploring the world</h2><p>Discover new places and save ideas for your next journey.</p></div><a class="vbtn" href="/countries">Explore Destinations →</a></section>
    <section class="vbox vstack trip-updates" id="alerts"><h2>Trip Updates & Support</h2>@forelse($bookings->take(4) as $booking)<a href="/confirmation/{{ $booking->reference }}">{{ $booking->reference }} · {{ ucfirst($booking->status) }} →</a>@empty<p>Sample dashboard only. Booking updates will appear here after you book a trip.</p>@endforelse<a href="/support">Contact travel support →</a></section>
</div>
@endsection
