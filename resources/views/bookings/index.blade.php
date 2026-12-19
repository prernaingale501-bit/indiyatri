@extends('layouts.voy')
@section('hero')
<x-pano photo="matterhorn" title="My Trips" tag="Your travel dashboard" desc="Plan, manage and track your bookings and travel details in one place."/>
@endsection
@section('content')
@php
[$upcoming,$past]=$bookings->partition(fn($b)=>$b->status==='confirmed'&&$b->travel_date->gte(today()));
@endphp
<div class="vtabs"><button class="vactive" data-filterby="Upcoming">Upcoming Trips ({{ $upcoming->count() }})</button><button data-filterby="Past">Past & Cancelled ({{ $past->count() }})</button><button data-filterby="Saved">Saved Trips</button></div>
@foreach(['Upcoming'=>$upcoming,'Past'=>$past] as $tab=>$records)
<section data-section="{{ $tab }}" @if($tab==='Past') hidden @endif>
@forelse($records as $booking)
<div class="vsplit"><section class="vbanner" style="--bg:url(/images/{{ match($booking->item->type){'flight'=>'travel/cumulus.jpg','bus'=>'travel/bushero.jpg','train'=>'travel/trainhero.jpg',default=>$booking->item->destination==='Japan'?'travel/fujilake.jpg':$booking->item->photo} }});margin:0"><small>{{ $booking->status }}</small><h2>{{ $booking->item->title }}</h2><p>{{ $booking->travel_date->format('D, d M Y') }}{{ $booking->return_date?' – '.$booking->return_date->format('d M Y'):'' }}　 ·　 {{ $booking->traveller_count }} travellers</p><a class="vbtn ghost" href="/confirmation/{{ $booking->reference }}">View Trip Details →</a></section>
<div class="vbox vstack"><h2>{{ $booking->item->destination }}</h2><b>{{ $booking->reference }}　·　₹{{ number_format($booking->total) }}</b><span>{{ $booking->travellers->pluck('name')->join(', ') }}</span>
@if($booking->status==='confirmed')<form method="POST" action="{{ route('bookings.cancel',$booking) }}" onsubmit="return confirm('Cancel this demo reservation?')">@csrf @method('PATCH')<button class="vbtn orange">Cancel booking →</button></form>@endif</div></div><br>
@empty
<div class="vbox">No {{ strtolower($tab) }} trips.</div><section class="vbanner" style="--bg:url(/images/travel/fujilake.jpg)"><small>Suggested trip</small><h2>Japan Journey</h2><p>Tokyo • Kyoto • Osaka</p><a class="vbtn" href="/holidays/japan">View Trip Details →</a></section>
@endforelse</section>@endforeach
<section data-section="Saved" hidden class="vbox"><h2>Saved Trips</h2><div data-saved class="vgrid"></div></section>
@if($upcoming->count())<div class="vtabs"><span>✓　Booked</span><span>✓　Confirmed</span><a href="/visa">Documents →</a><span>Travel　{{ $upcoming->min('travel_date')->format('d M') }}</span></div>@endif
<div class="vgrid" style="margin-top:1em;--n:3"><section class="vbox vstack"><h2>Itinerary Overview</h2>
@if($upcoming->contains(fn($b)=>$b->item->title==='Japan in bloom'))@include('voy.days')@endif<a href="/planner">View saved plans →</a><a href="/holidays/japan">Japan sample itinerary →</a></section>
<section class="vbox vstack"><h2>Travel Documents</h2><a href="/visa">Visa & document checklist →</a>@foreach($upcoming as $trip)<a href="/confirmation/{{ $trip->reference }}#ticket"><x-glyph name="FileText"/>　{{ $trip->item->title }} · Summary →</a>@endforeach
<a href="/support">Booking assistance →</a><hr><h3>Manage Changes</h3><p>Cancel upcoming reservations from your trip card. For a different date or route, choose a new journey.</p><a href="/#book">Find another trip →</a></section>
<section class="vbox vstack" id="alerts"><h2>Trip Updates</h2>@forelse($bookings->take(4) as $booking)<a href="/confirmation/{{ $booking->reference }}">{{ $booking->reference }} · {{ $booking->status }} →</a>@empty No booking alerts. @endforelse<hr><h3>Booking Management</h3>@foreach(['Plane'=>'Flights','BedDouble'=>'Hotels','TrainFront'=>'Trains','Bus'=>'Buses','Sparkles'=>'Experiences'] as $icon=>$name)<a href="/{{ strtolower($name) }}"><x-glyph :name="$icon"/>　{{ $name }} →</a>@endforeach</section></div>
<x-deck title="Plan Your Next Adventure" href="/countries" :cards="[['Japan','fujilake','/country/japan','Tokyo, Kyoto and Osaka'],['Switzerland','swiss','/country/switzerland','Alpine rail journeys'],['Indonesia','bali','/country/indonesia','Bali and island escapes']]"/>
<section class="vbanner" style="--bg:url(/images/travel/swissrail.jpg)"><h2>Explore new destinations</h2><a class="vbtn" href="/world">Explore the globe →</a></section>
@endsection
