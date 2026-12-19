@extends('layouts.voy')
@section('hero')
<x-pano photo="fujilake" tag="Holidays　›　Asia　›　Japan" title="Japan Holiday Package" desc="7 Days • Tokyo, Mount Fuji, Kyoto & Osaka"><x-slot:actions><div class="vrow"><x-glyph name="CalendarDays"/> 6 Nights　<x-glyph name="Mountain"/> Sightseeing　<x-glyph name="Hotel"/>Hotels</div></x-slot:actions></x-pano>
@endsection
@section('content')
<div class="vtabs">@foreach(['Overview','Itinerary','Hotels','Inclusions','Transport','Customize'] as $tab)<a href="#{{ $tab }}">{{ $tab }}</a>@endforeach</div>
@php($tour=App\Models\InventoryItem::where('type','package')->where('title','Japan in bloom')->firstOrFail())
<div id="Overview" class="vsplit"><div class="vstack"><div class="vbox" id="Itinerary"><h2>Tour Itinerary – 7 Days <a href="/country/japan">View on Map →</a></h2>@include('voy.days')</div>
<div class="vbox" id="Hotels"><x-deck title="Hotels (Indicative)" :cards="[['Tokyo · 2 nights','tokyoroom'],['Kyoto · 2 nights','tatami'],['Osaka · 2 nights','sleep']]"/></div>
<div id="Transport" class="vbox"><x-deck title="Transportation" :cards="[['Airport Transfers','plane','/search?type=transfer'],['Rail Journey','trainhero','/experiences'],['Sightseeing','bushero','/experiences']]"/></div></div>
<aside class="vstack"><form action="/book/{{ $tour->id }}/checkout" class="vbox vstack"><h2>Japan Holiday Package (7 Days)</h2><h3>₹{{ number_format($tour->price) }} per person</h3>
<label>Start date<input type="date" name="departure" required value="{{ now()->addMonth()->toDateString() }}"></label><label>Adults<input name="travellers" type="number" min="1" max="9" value="2"></label><button class="vbtn orange">Book This Package →</button><a class="vbtn pale" href="/planner?destination=Japan">Customize & Get Quote</a></form>
<div id="Inclusions" class="vbox"><h2>Inclusions & Exclusions</h2><div class="vbox" style="background:#dcf9ed"><h3>✓ Inclusions</h3>6 nights hotel stay<br>Daily breakfast<br>Airport transfers<br>Tokyo to Kyoto rail<br>Sightseeing and transfers</div><div class="vbox" style="background:#ffeded"><h3>× Exclusions</h3>International flights<br>Visa fees<br>Lunch and dinner<br>Personal expenses<br>Travel insurance</div></div>
<div class="vbox" id="Customize"><h3>Customize Your Trip</h3><p>Adjust the duration, hotels and activities.</p><a class="vbtn" href="/planner?destination=Japan">Build My Custom Trip →</a></div></aside></div>
<h2 id="JapanGallery">Trip Gallery – Japan</h2><div class="vgrid trip-gallery" style="--n:5">@foreach(['gate','tokyo','fuji','kimono','castle'] as $photo)<button data-show="{{ $photo }}"><img class="vpic" src="/images/travel/{{ $photo }}.jpg" alt="{{ $photo }}"></button>@endforeach</div>
@endsection
