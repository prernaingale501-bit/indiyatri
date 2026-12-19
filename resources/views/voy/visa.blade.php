@extends('layouts.voy')
@section('hero')
<x-pano title="Visa Assistance & Travel Documents" photo="visahero" tag="Visa & Documents" desc="Organize your trip documents and track your preparation."/>
@endsection
@section('content')
<div class="vtabs"><a href="#apply">Visa Assistance</a><a href="#check">Passports</a><a href="#check">Travel Documents</a><a href="#status">Preparation Status</a><a href="/support">Guides & Resources</a></div>
<h2 id="apply">Prepare for a Travel Visa</h2>
<form class="vbox vgrid visa-check-form" action="#check">
@foreach(['destination'=>['France','India','Indonesia','Switzerland','Japan'],'passport'=>['India','France','Indonesia','Switzerland','Japan']] as $key=>$countries)
<label>Select {{ ucfirst($key) }}<select name="{{ $key }}">@foreach($countries as $country)<option @selected(request($key,$key==='destination'?'France':'India')===$country)>{{ $country }}</option>@endforeach</select></label>@endforeach<button class="vbtn orange">Prepare Checklist →</button></form>
@php($visaDestination=request('destination','France'))
<br><div class="vgrid" style="--n:2"><img class="vpic" src="/images/travel/{{ ['Japan'=>'fujilake','France'=>'paris','India'=>'taj','Indonesia'=>'bali','Switzerland'=>'swiss'][$visaDestination]??'earth' }}.jpg" alt="">
<div class="vbox"><h2>Eligibility Guidance</h2><p>This is a planning checklist. Check the destination’s official immigration service for current entry rules and fees before booking.</p></div>
<div class="vbox vstack" id="check"><h2>Document Checklist</h2><b>{{ $visaDestination }} · {{ request('passport','India') }} passport</b>
@foreach(['Passport','Passport-size photographs','Application form','Travel itinerary','Financial documents','Additional supporting documents'] as $doc)<label><input type="checkbox" data-prep="{{ $doc }}">　<x-glyph :name="['BookOpen','Camera','FileText','CalendarDays','Coins','Package'][$loop->index]"/>　{{ $doc }}</label><hr>@endforeach<button class="vbtn pale" onclick="window.print()">Print / Save Checklist</button></div>
<div class="vbox"><h2>Document Preview</h2><p>Use sample files only. Files remain on this device and clear on reload.</p><label class="vbox vtiles" style="padding:4em 1em;border:2px dashed #0091ae"><x-glyph name="FileText"/> Choose PDF, JPG or PNG files<input type="file" id="files" accept="application/pdf,image/png,image/jpeg" multiple></label><div id="docs" class="vstack"></div></div></div>
<div class="vbox" id="status"><h2>Preparation Status</h2><progress style="width:100%" max="6" value="0"></progress><output></output><p>No visa application has been submitted.</p></div>
<h2>Related Travel Services</h2><div class="vgrid" style="--n:5">@foreach(['Plane'=>'Flights','Hotel'=>'Hotels','TrainFront'=>'Trains','Bus'=>'Buses','Headphones'=>'Support'] as $icon=>$label)<a class="vbox vtiles" href="/{{ strtolower($label) }}"><x-glyph :name="$icon"/>{{ $label }}</a>@endforeach</div>
@endsection
