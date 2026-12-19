@extends('layouts.voy')
@section('hero')
<x-pano photo="bali" tag="Experiences Marketplace" title="Discover Destinations Through Experiences" desc="Curated activities, cultural experiences and unique local tours that bring your journey to life."><x-slot:actions><div class="vrow"><x-glyph name="Compass"/> Local tours <x-glyph name="Ticket"/> Curated activities <x-glyph name="CalendarDays"/> Easy booking</div></x-slot:actions></x-pano>
@endsection
@section('content')
@php($items=App\Models\InventoryItem::where('type','experience')->where('destination','Japan')->get())
<form class="vbox vgrid" action="/search" style="--n:4"><input type="hidden" name="type" value="experience"><label>Location<select name="destination"><option>Japan</option><option>Bali</option></select></label><label>Date<input type="date" required name="departure" value="{{ now()->addMonth()->toDateString() }}"></label><label>Travellers<input type="number" name="travellers" value="2" min="1" max="9"></label><button class="vbtn orange">Search Experiences →</button></form>
<h2>Explore Experience Categories <a href="/experiences">View All Categories →</a></h2>
<div class="vgrid" style="--n:7">@foreach(['Cultural Tours','Food & Dining','Train Journeys','Wellness & Onsen','Nature & Outdoors','Temples & Heritage','Seasonal Experiences'] as $category)
<button class="vbox vtiles" data-category="{{ [1,4,2,3,5,0,5][$loop->index] }}" style="padding:.7em .2em .2em"><x-glyph :name="['Landmark','Utensils','TrainFront','Waves','Mountain','Castle','Flower2'][$loop->index]"/>{{ $category }}<img class="vpic" style="height:7vw;margin-top:.75em" src="/images/travel/{{ ['gate','sushi','trainhero','onsen','fuji','kimono','sakura'][$loop->index] }}.jpg" alt=""></button>@endforeach</div>
<h2>Featured Experience – Immersive & Authentic</h2>
@foreach($items as $item)
<div class="vsplit vbox" data-feature="{{ $loop->index }}" @if($loop->index!==1) hidden @endif><button data-show="{{ $loop->index===1?'teahouse':basename($item->photo,'.jpg') }}"><img class="vpic" style="height:23vw" src="/images/{{ $loop->index===1?'travel/teahouse.jpg':$item->photo }}" alt="{{ $item->title }}"></button><div class="vstack"><h2>{{ $item->title }}</h2><p>Japan · {{ $item->meta['duration'] }}</p><div class="vrow"><button data-step="-1">← Previous</button><button data-step="1">Next →</button></div><h3>From ₹{{ number_format($item->price) }} per adult</h3><a class="vbtn" href="/book/{{ $item->id }}">View Details & Book →</a></div></div>
@endforeach
@include('voy.products',['heading'=>'Popular Experiences in Japan'])
@endsection
