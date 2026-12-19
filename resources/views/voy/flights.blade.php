@extends('layouts.voy')
@section('hero')
<x-pano photo="cumulus" tag="IndYatra Flights" title="Book Flights Worldwide" desc="Compare flights, find great fares, and travel around the world with ease."><x-slot:actions><div class="vrow"><x-glyph name="Globe"/> Global routes <x-glyph name="ShieldCheck"/> Flexible booking <x-glyph name="Headphones"/> Travel support</div></x-slot:actions><div class="jet-stage">@include('bookings.aircraft',['compact'=>true,'heroJet'=>true])</div></x-pano>
@endsection
@section('content')
@include('voy.query',['type'=>'flight'])
<div class="vtabs trust">@foreach(['Globe'=>'Destinations','Luggage'=>'Manage Booking','Ticket'=>'Offers','BookOpen'=>'Visa & Travel Info','BellRing'=>'Support'] as $icon=>$name)<a href="{{ ['/countries','/my-trips','/offers','/visa','/support'][$loop->index] }}"><x-glyph :name="$icon"/>{{ $name }}</a>@endforeach</div>
@include('voy.coupons',['label'=>'Flight Offers You May Like'])
<x-deck title="Popular Routes from Indian Cities" :cards="collect(['Delhi'=>'London','Mumbai'=>'Singapore','Bengaluru'=>'Dubai','Hyderabad'=>'Bangkok','Delhi '=>'Paris'])->map(fn($to,$from)=>[$from.' → '.$to,['london','singaporebay','dubai','bangkok','paris'][array_search($to,['London','Singapore','Dubai','Bangkok','Paris'])],'/search?type=flight&origin='.trim($from).'&destination='.$to])->all()"/>
<h2>Choose from Leading Airlines</h2><div class="vtabs">@foreach(['Air India','IndiGo','Emirates','Singapore Airlines','British Airways'] as $air)<a href="/search?type=flight&airline={{ urlencode($air) }}"><x-glyph name="Plane"/>{{ $air }}</a>@endforeach</div>
<section class="vbanner flexible"  style="--bg:url(/images/travel/flight.jpg)"><h2>Flexible Dates? Find Better Fares</h2><a class="vbtn" href="/search?type=flight#week">Explore Flexible Dates →</a><form class="vbox" action="/search"><input type="hidden" name="type" value="flight"><input type="hidden" name="origin" value="Delhi"><input type="hidden" name="destination" value="London"><label><x-glyph name="CalendarDays"/> Delhi → London<input name="departure" type="date" required min="{{ today()->toDateString() }}" value="{{ now()->addMonth()->toDateString() }}"></label><button class="vbtn">Check nearby fares →</button></form></section>
@endsection
