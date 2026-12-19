@extends('layouts.voy')
@section('title', $plan->title)
@section('hero')
<x-pano :title="$plan->title" tag="Your itinerary" :photo="['Japan'=>'fujilake','India'=>'taj','Switzerland'=>'swissrail','France'=>'paris','Indonesia'=>'bali','Tokyo'=>'tokyoblue','Bali'=>'balipool'][$plan->destination]??'earth-space-hero.png'" :desc="ucfirst(data_get($plan->itinerary,'0.pace','balanced')).' pace'"/>
@endsection
@section('content')
<section class="vsplit"><div class="vbox"><form method="post" action="{{route('planner.update',$plan->share_token)}}">@csrf @method('PATCH')
<h2>Itinerary</h2><p>{{ $plan->prompt }}</p>
@if($errors->any())<p>{{ $errors->first() }}</p>@endif
<div data-days>@foreach(old('titles',array_column($plan->itinerary,'title')) as $title)
<div class="editable field"><label>Day {{ $loop->iteration }}</label><textarea required maxlength="240" name="titles[]" aria-label="Day {{ $loop->iteration }}">{{ $title }}</textarea><button type="button" data-remove>Remove</button></div>
@endforeach</div>
<div class="vrow"><button type="button" data-add><x-glyph name="Plus"/> Add day</button> <button class="vbtn">Save Plan</button> <button type="button" onclick="print()"><x-glyph name="Printer"/> Print</button></div></form></div><aside class="vbox"><div class="eyebrow">Plan summary</div><h2 style="font-size:2rem">{{ $plan->destination }}</h2><div class="summary-line"><span>Duration</span><strong>{{ $plan->days }} days</strong></div><div class="summary-line"><span>Working budget</span><strong>₹{{ number_format($plan->budget) }}</strong></div><div class="summary-line"><span>Stay</span><strong>₹{{ number_format(round($plan->budget*.35)) }}</strong></div><div class="summary-line"><span>Transport</span><strong>₹{{ number_format(round($plan->budget*.4)) }}</strong></div><div class="summary-line"><span>Experiences</span><strong>₹{{ number_format(round($plan->budget*.25)) }}</strong></div><a class="vbtn" style="margin-top:1rem" href="{{ route('search',['type'=>'flight','origin'=>'Mumbai','destination'=>$plan->destination,'departure'=>now()->addMonth()->toDateString(),'travellers'=>1]) }}">Find flights</a></aside></section>
@endsection
