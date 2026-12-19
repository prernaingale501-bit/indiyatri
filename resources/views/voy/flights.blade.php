@extends('layouts.voy')
@section('hero')
<x-pano photo="cumulus" tag="IndiYatra Flights" title="Book Flights Worldwide" desc="Compare flights, find great fares, and travel around the world with ease."><x-slot:actions><div class="vrow"><x-glyph name="Globe"/> Global routes <x-glyph name="ShieldCheck"/> Flexible booking <x-glyph name="Headphones"/> Travel support</div></x-slot:actions><div class="jet-stage">@include('bookings.aircraft',['compact'=>true,'heroJet'=>true])</div></x-pano>
@endsection
@section('content')
@include('voy.query',['type'=>'flight'])
<div class="vtabs trust">@foreach(['Globe'=>'Destinations','Luggage'=>'Manage Booking','Ticket'=>'Offers','BookOpen'=>'Visa & Travel Info','BellRing'=>'Support'] as $icon=>$name)<a href="{{ ['/countries','/my-trips','/offers','/visa','/support'][$loop->index] }}"><x-glyph :name="$icon"/>{{ $name }}</a>@endforeach</div>
@include('voy.coupons',['label'=>'Flight Offers You May Like'])
<x-deck title="Popular Routes from Indian Cities" :cards="collect(['Delhi'=>'Tokyo','Mumbai'=>'Singapore','Bengaluru'=>'Dubai','Delhi '=>'London','Hyderabad'=>'Bangkok'])->map(fn($to,$from)=>[$from.' → '.$to,['tokyo.webp','singaporebay','dubai','london','bangkok'][array_search($to,['Tokyo','Singapore','Dubai','London','Bangkok'])],'/search?type=flight&origin='.trim($from).'&destination='.$to])->all()"/>
<h2>Choose from Leading Airlines</h2><div class="vtabs">@foreach(['Air India','IndiGo','Emirates','Singapore Airlines','Japan Airlines'] as $air)<a href="/search?type=flight&airline={{ urlencode($air) }}"><x-glyph name="Plane"/>{{ $air }}</a>@endforeach</div>
<section class="vbanner flexible"  style="--bg:url(/images/travel/flight.jpg)"><h2>Flexible Dates? Find Better Fares</h2><a class="vbtn" href="/search?type=flight#week">Explore Flexible Dates →</a><form class="vbox" action="/search"><input type="hidden" name="type" value="flight"><input type="hidden" name="origin" value="Delhi"><input type="hidden" name="destination" value="Tokyo"><label><x-glyph name="CalendarDays"/> Delhi → Tokyo<input name="departure" type="date" required min="{{ today()->toDateString() }}" value="{{ now()->addMonth()->toDateString() }}"></label><button class="vbtn">Check nearby fares →</button></form></section>
@endsection
