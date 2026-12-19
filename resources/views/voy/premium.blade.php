@extends('layouts.voy')
@section('hero')
<x-pano title="Cruises & Premium Journeys" photo="cruisehero" tag="Cruises & Premium Journeys" desc="Discover ocean cruises, private aviation and bespoke journeys, all in one place."/>
@endsection
@section('content')
<div class="vtabs">@foreach(['All Premium','Cruises','Private Aviation','Luxury Trains','Yacht Charters'] as $name)<button data-filterby="{{ $loop->first?'':$name }}">{{ $name }}</button>@endforeach</div>
<form class="vbox vgrid voyage-search-panel" id="voyages" style="--n:4"><label>Destination<select name="region"><option value="">Any Destination</option>@foreach(['Mediterranean','Alaska','Southeast Asia','Dubai'] as $name)<option>{{ $name }}</option>@endforeach</select></label><label>Travel Window<input type="month" name="window" required value="{{ now()->addMonths(4)->format('Y-m') }}"></label><label>Travellers<input name="guests" type="number" min="1" max="25" value="2"></label><button class="vbtn orange">Search Voyages →</button></form>
@foreach([['Mediterranean'=>'greece','Alaska'=>'cruisehero','Southeast Asia'=>'sea','Dubai'=>'dubai'],['Private Aviation'=>'jetcharter','Luxury Trains'=>'swissrail','Yacht Charters'=>'privateyacht']] as $group)
<h2>{{ $loop->first?'Popular Cruise Routes':'Premium Journeys' }}</h2><div class="vgrid" style="--n:{{ count($group) }}">@foreach($group as $name=>$img)
<div class="vbox vstack" data-section="{{ $loop->parent->first?'Cruises':$name }}" data-regionname="{{ $name }}"><img class="vpic" src="/images/travel/{{ $img }}.jpg" alt=""><h3>{{ $name }} {{ $loop->parent->first?'Cruise':'' }}</h3><button class="vbtn pale" data-quote="{{ $name }}">Explore →</button></div>
@endforeach</div>@endforeach
<section class="vbanner" style="--bg:url(/images/travel/greece.jpg)"><small>Featured Voyage</small><h2>Aegean Odyssey Cruise</h2><p>Athens • Mykonos • Santorini • Kusadasi<br>10 days · From ₹1,85,000 per person</p><button class="vbtn" data-quote="Aegean Odyssey Cruise">Request a Quote →</button></section>
<form class="vbox vstack premium-quote-form" method="post" id="quote" action="/requests">@csrf<h2>Request a Quote</h2><input type="hidden" name="subject" value="Premium journey quote"><label>Journey details<textarea name="message" required></textarea></label><label>Email<input type="email" name="email" required></label><button class="vbtn">Save Quote Request Locally →</button></form>
@endsection
