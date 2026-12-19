@extends('layouts.voy')
@section('hero')
<script src="/geo.js"></script>
<x-pano title="Countries Directory" photo="earth-space-hero.png" tag="Explore the world" desc="Discover countries, cultures and experiences across every continent. Find your next destination with IndYatra."><x-slot:actions><input id="lookup" type="search" placeholder="Search a country, e.g. India, France, Italy…" aria-label="Country"></x-slot:actions></x-pano>
@endsection
@section('content')
<div class="vtabs">@foreach(['All Continents','Asia','Europe','Africa','North America','South America','Oceania','Antarctica'] as $r)<button data-region="{{ $loop->first?'':$r }}" @class(['vactive'=>$loop->first])><x-glyph :name="['Globe','Mountain','Landmark','Sun','Map','Trees','Waves','Snowflake'][$loop->index]"/>{{ $r }}</button>@endforeach</div>
<x-deck title="Explore Countries" href="/world" :n="4" :cards="[['India','taj','/country/india'],['France','paris','/country/france'],['Italy','italy','/search?type=package&destination=Italy'],['Switzerland','swiss','/country/switzerland'],['Indonesia','bali','/country/indonesia'],['Japan','fujilake','/country/japan'],['UAE','dubai'],['Singapore','singaporebay'],['Thailand','bangkok'],['United States','america'],['United Kingdom','london'],['Australia','sydney']]"/>
<h2>All Countries A – Z <a href="/world">View on Map →</a></h2>
<div class="vtabs" style="font-size:.85em">@foreach(['All',...range('A','Z')] as $l)<button data-letter="{{ $l==='All'?'':$l }}">{{ $l }}</button>@endforeach</div>
<div class="vsplit"><div class="vbox vgrid" id="az" style="--n:4;max-height:28em;overflow:auto"></div><a class="vbanner" style="--bg:url(/images/travel/earth.jpg)" href="/world">Explore on Map →</a></div>
@endsection
