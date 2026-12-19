@extends('layouts.voy')
@section('hero')
<x-pano photo="bali" tag="Experiences Marketplace" title="Discover Destinations Through Experiences" desc="Curated activities, cultural experiences and unique local tours that bring your journey to life."><x-slot:actions><div class="vrow"><x-glyph name="Compass"/> Local tours <x-glyph name="Ticket"/> Curated activities <x-glyph name="CalendarDays"/> Easy booking</div></x-slot:actions></x-pano>
@endsection
@section('content')
@php($items=App\Models\InventoryItem::where('type','experience')->orderBy('destination')->get())
<form class="vbox vgrid voyage-search-panel" action="/search" style="--n:4"><input type="hidden" name="type" value="experience"><label>Location<select name="destination">@foreach($items->pluck('destination')->unique()->filter()->values() as $place)<option @selected(request('destination','Bali')===$place)>{{ $place }}</option>@endforeach</select></label><label>Date<input type="date" required name="departure" value="{{ now()->addMonth()->toDateString() }}"></label><label>Travellers<input type="number" name="travellers" value="2" min="1" max="9"></label><button class="vbtn orange">Search Experiences →</button></form>
<h2>Explore Experience Categories <a href="/experiences">View All Categories →</a></h2>
<div class="vgrid experience-category-grid" style="--n:7">@foreach(['Cultural Tours','Food & Dining','Scenic Rail','Wellness & Spas','Nature & Outdoors','Landmarks','Island Escapes'] as $category)
<button class="vbox vtiles experience-category-tile" data-category="{{ [1,4,2,3,5,0,5][$loop->index] }}"><span class="experience-category-label"><x-glyph :name="['Landmark','Utensils','TrainFront','Waves','Mountain','Castle','Palmtree'][$loop->index]"/>{{ $category }}</span><img class="vpic experience-category-image" src="/images/travel/{{ ['italy','bali','swissrail','pool','matterhorn','taj','sea'][$loop->index] }}.jpg" alt=""></button>@endforeach</div>
<h2>Featured Experience – Immersive & Authentic</h2>
@foreach($items as $item)
<div class="vsplit vbox" data-feature="{{ $loop->index }}" @if($loop->index!==1) hidden @endif><button class="experience-feature-image" data-show="{{ basename($item->photo,'.jpg') }}"><img class="vpic" src="/images/{{ $item->photo }}" alt="{{ $item->title }}"></button><div class="vstack"><h2>{{ $item->title }}</h2><p>{{ $item->destination }} · {{ data_get($item->meta,'duration','Flexible timing') }}</p><div class="vrow"><button data-step="-1">← Previous</button><button data-step="1">Next →</button></div><h3>From ₹{{ number_format($item->price) }} per adult</h3><a class="vbtn" href="/book/{{ $item->id }}">View Details & Book →</a></div></div>
@endforeach
@include('voy.products',['heading'=>'Popular Experiences Around the World'])
@endsection
