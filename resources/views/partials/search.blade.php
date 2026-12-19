@php
$active=request()->string('type','flight')->toString();
$start=request()->string('departure',now()->addMonth()->toDateString())->toString();
@endphp
<section class="finder box" id="book">
<div class="service-tabs">
@foreach(['flight'=>'Flights','hotel'=>'Hotels','train'=>'Trains','bus'=>'Buses','experience'=>'Experiences','package'=>'Holidays','visa'=>'Visa'] as $key=>$label)
<button data-service="{{ $key }}" class="{{ $active===$key?'active':'' }}"><x-glyph :name="['Plane','Hotel','TrainFront','Bus','Ticket','Package','FileText'][$loop->index]"/>{{ $label }}</button>
@endforeach
</div>
<form action="/search" class="query">
<input type="hidden" name="type" value="{{ $active }}">
<label data-origin>From<input name="origin" value="{{ request()->string('origin','New Delhi (DEL)') }}"></label>
<button data-swap type="button" aria-label="Swap cities">⇄</button>
<label>To<input name="destination" required value="{{ request()->string('destination','Goa (GOI)') }}"></label>
<label>Departure<input name="departure" type="date" required min="{{ today()->toDateString() }}" value="{{ $start }}"></label>
<label>Return<input name="return" type="date" value="{{ request()->string('return',request()->has('departure')?'':now()->addMonth()->addWeek()->toDateString()) }}"></label>
<label>Travellers / Class<select name="travellers">@foreach(range(1,9) as $n)<option value="{{ $n }}" @selected(request('travellers',2)==$n)>{{ $n }} {{ Str::plural('Traveller',$n) }} · Economy</option>@endforeach</select></label>
<button class="button">{{ request()->routeIs('search')?'Modify Search':'Search' }}　→</button></form>
@if($errors->any())<p class="validation">{{ $errors->first() }}</p>@endif
</section>
