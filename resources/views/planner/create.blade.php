@extends('layouts.voy')
@section('title','Trip Planner')
@php
$photos=['Japan'=>'fujilake','India'=>'taj','France'=>'paris','Indonesia'=>'bali','Switzerland'=>'swissrail','Bali'=>'balipool','Tokyo'=>'tokyoblue'];
$model=in_array($selected,['Japan','India','France','Indonesia','Switzerland']);
@endphp
@section('hero')
<script src="/geo.js"></script>
<x-pano :photo="$photos[$selected]??'earth-space-hero.png'" :title="'Plan your trip to '.$selected" tag="Trip planner" desc="Choose a pace, set a budget and edit your day-by-day itinerary.">
<x-slot:actions><a class="vbtn" href="#plan"><x-glyph name="CalendarDays"/> Customize your trip</a></x-slot:actions>
@if($model)<div class="vscene"><div><canvas data-model="{{ $selected }}" tabindex="0" aria-label="Route Map · Rotate {{ $selected }}"></canvas></div>
<div class="vzoom"><button data-z="1.25" aria-label="Zoom in"><x-glyph name="Plus"/></button><button data-z=".8" aria-label="Zoom out"><x-glyph name="Minus"/></button><button data-spinmap aria-label="Rotate"><x-glyph name="Orbit"/></button></div></div>@endif
</x-pano>
@endsection
@section('content')
<div class="vsplit" style="--cols:1.05fr 1.35fr .85fr">
<form id="plan" class="vbox vstack" method="post" action="/planner">@csrf
<h2>Trip details</h2>
<label>Destination<select name="destination" id="destination">@foreach(array_unique([$selected,...array_keys($photos),...$destinations->pluck('name')->all()]) as $name)<option>{{ $name }}</option>@endforeach</select></label>
<div class="vgrid" style="--n:2"><label>Days<input id="days" type="number" required min="2" max="21" name="days" value="{{ old('days',request()->integer('days',7)) }}"></label>
<label>Budget (₹)<input type="number" id="budget" name="budget" min="10000" max="10000000" required value="{{ old('budget',request()->integer('budget',150000)) }}"></label></div>
<label>Travel pace<select id="pace" name="pace">@foreach(['balanced','relaxed','active'] as $pace)<option value="{{ $pace }}" @selected(old('pace',request('pace'))===$pace)>{{ ucfirst($pace) }}</option>@endforeach</select></label>
<label>Travel notes<textarea id="prompt" name="prompt" rows="4" maxlength="1000" placeholder="Interests, food preferences and must-see places">{{ old('prompt',request()->string('city')) }}</textarea></label>
<button class="vbtn">Save & edit itinerary <x-glyph name="ArrowRight"/></button>
</form>
<section class="vbox"><h2>{{ $selected }} itinerary</h2><ol class="day-preview" data-preview-days="{{ json_encode($stops) }}"></ol></section>
<aside class="vstack"><div class="vbox"><h3>Budget summary</h3><h2 data-budget></h2><div data-costs></div></div>
<details class="vbox" open><summary>Saved plans ({{ $plans->count() }})</summary>@forelse($plans as $saved)<p><a href="{{ route('planner.show',$saved->share_token) }}">{{ $saved->title }} →</a></p>@empty<p>Your saved itineraries will appear here.</p>@endforelse</details>
<a class="vbtn pale" href="{{ route('search',['type'=>'package','destination'=>$selected]) }}">Find packages</a></aside></div>
@endsection
