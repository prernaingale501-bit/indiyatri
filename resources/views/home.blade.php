@extends('layouts.voy')
@section('title','Discover the World')
@section('hero')
@if(isset($globeDestinations))
<div class="journey">@include('journey.scene',['scene'=>1,'destinations'=>$globeDestinations])</div>
@else
<x-pano class="vhome" photo="atlas" title="Your world awaits" tag="Plan • Book • Explore" desc="Discover breathtaking destinations, plan seamless trips, and create memories across the globe."><x-slot:actions><div class="vrow"><a class="vbtn" href="/planner">Plan Your Trip　→</a><button class="vbtn ghost" data-preview="stories">▶　Watch Experience</button></div></x-slot:actions><div class="vhotspots">@foreach(['Italy'=>'/search?type=package&destination=Italy','France'=>'/country/france','India'=>'/country/india','Japan'=>'/country/japan'] as $key=>$path)<a href="{{ $path }}" aria-label="{{ $key }}" title="{{ $key }}" style="left:{{ [63,70,80,86][$loop->index] }}%;top:{{ [51,46,53,43][$loop->index] }}%"></a>@endforeach</div></x-pano>
@endif
@endsection
@section('content')
@if(isset($globeDestinations))
<div class="world-home-query">
@include('voy.query',['home'=>true,'type'=>in_array(request('type'),['flight','hotel','package','train','bus','transfer','experience'])?request('type'):'flight'])
</div>
@include('voy.home-destinations')
@include('voy.coupons')
@else
@include('voy.query',['home'=>true,'type'=>in_array(request('type'),['flight','hotel','package','train','bus','transfer','experience'])?request('type'):'flight'])
@include('voy.coupons')
@include('voy.trends')
@endif
<div class="holiday-strip"><x-deck title="Curated Holidays for Every Traveller" href="/search?type=package" :cards="[['Japan Cherry Blossom Trail','japan','/holidays/japan','Tokyo · Kyoto · Osaka　₹1,29,999'],['Switzerland Scenic Escape','swiss','/country/switzerland','Zurich · Interlaken　₹1,59,999'],['Greece Island Getaway','greece','/search?type=package&destination=Greece','Athens · Santorini　₹1,39,000'],['Maldives Beach Retreat','sea','/search?type=package&destination=Maldives','Private island　₹1,39,000']]"/></div>
<div class="vgrid final-promos" style="--n:2">@foreach(['business'=>'Experience Comfort in the Sky','suitehero'=>'Stay Your Way'] as $img=>$title)<section class="vbanner" style="--bg:url(/images/travel/{{ $img }}.jpg)"><x-glyph :name="$loop->first?'Plane':'BedDouble'"/><h2>{{ $title }}</h2><p>{{ $loop->first?'Choose your seat and explore the cabin.':'From city hotels to island retreats.' }}</p><a class="vbtn pale" href="/{{ $loop->first?'flights':'hotels' }}">Explore {{ $loop->first?'Flights':'Hotels' }} →</a></section>@endforeach</div>
@endsection
