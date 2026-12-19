@extends('layouts.voy')
@section('hero')
@php
$flight=$search['type']==='flight';
$hotel=$search['type']==='hotel';
$city=$search['destination'];
$dates=\Carbon\Carbon::parse($search['departure'])->format('D, j M').(empty($search['return'])?'':' – '.\Carbon\Carbon::parse($search['return'])->format('D, j M'));
@endphp
@php
$map=$hotel&&strtolower($city)==='bali';
[$heading,$photo,$sub]=match($search['type']){
 'flight'=>['Flight Results','cumulus','Compare flights, choose the best fare and book your trip to '.$city.'.'],
 'hotel'=>[(in_array(request('stay'),['Villas','Resorts'])?request('stay'):'Stay').' in '.$city,$map?'bali':'lagoon','Discover handpicked stays, from beachfront resorts to quiet retreats.'],
 'bus'=>['Book Intercity Buses Across India','bushero','Comfortable, convenient travel to cities and hill stations.'],
 'train'=>['Book Trains Across India','trainhero','Compare train tickets, preview your compartment and choose your berth.'],
 default=>[ucfirst($search['type']).' options in '.$city,'atlas','Choose a journey for your dates.']};
@endphp
<x-pano :photo="$photo" :title="$heading" :desc="$sub" tag="Book with IndYatra"><x-slot:actions><div class="vrow"><x-glyph name="CalendarDays"/>Flexible Dates　 <x-glyph name="ShieldCheck"/> Easy Booking　 <x-glyph name="BellRing"/> Travel Support</div></x-slot:actions>
@if($flight)<div class="jet-stage">@include('bookings.aircraft',['heroJet'=>true,'compact'=>true])</div>
@elseif(in_array($search['type'],['bus','train']))
<div class="ground-stage"><canvas data-ground="{{ $search['type'] }}" aria-label="Drag to rotate the {{ $search['type'] }}"></canvas><div class="ground-tools"><button data-drive aria-label="Pause movement"><x-glyph name="Pause"/></button><button data-angle>Side view</button><button data-home-angle aria-label="Reset camera"><x-glyph name="RotateCcw"/></button><button data-ground-full aria-label="Fullscreen"><x-glyph name="Maximize"/></button></div></div>
@endif
</x-pano>
@endsection
@section('content')
@include('voy.query')
@if($map)<div class="vtabs"><button data-list>List View</button><button data-both>List + Map</button></div>@endif
<section class="vsplit vresults" data-results="{{ $search['type'] }}" style="--cols:{{ $map?'1fr 3fr 1.85fr':'1fr 4fr' }};margin-top:2em">
<aside class="box filters"><h3>Filters</h3><button data-reset>Clear All</button>
@if($flight)<h4>Stops</h4><label><input type="checkbox" data-direct> Non-stop</label>@endif
<h4>{{ $hotel?'Properties':'Providers' }}</h4>
@foreach($items->getCollection()->pluck($hotel?'title':'provider')->unique() as $name)
<label><input type="checkbox" value="{{ $name }}" data-filter> {{ $name }}</label>
@endforeach
<h4>Price up to</h4><input type="range" min="0" max="{{ $items->max('price')?:1 }}" value="{{ $items->max('price')?:1 }}" data-limit><output>₹{{ number_format($items->max('price')?:0) }}</output>
@if($flight||in_array($search['type'],['train','bus']))<h4>Departure Time</h4>@foreach(['Morning','Afternoon','Evening','Night'] as $period)<label><input type="checkbox" data-period value="{{ $loop->index }}"> {{ $period }}</label>@endforeach
@if(!$flight)<h4>Amenities</h4>@foreach($items->getCollection()->pluck('meta.amenities')->flatten()->filter()->unique() as $a)<label><input type="checkbox" data-amenity value="{{ $a }}"> {{ $a }}</label>@endforeach @endif
@elseif($hotel)<h4>Guest Rating</h4><select data-rating><option value="0">Any rating</option><option>4.7</option><option>4.8</option></select>
<h4>Amenities</h4>@foreach($items->getCollection()->pluck('meta.amenities')->flatten()->unique() as $amenity)<label><input type="checkbox" data-amenity value="{{ $amenity }}"> {{ $amenity }}</label>@endforeach
@endif
<h4>Sort by</h4><a href="{{ request()->fullUrlWithQuery(['sort'=>request('sort')==='price_desc'?'price':'price_desc']) }}">Price {{ request('sort')==='price_desc'?'↑':'↓' }}　⇅</a></aside>
<div class="journey-list"><h2>{{ $hotel?'Hotels in '.$city:($search['origin']?$search['origin'].' → '.$city:$city) }}　<small><span data-count>{{ $items->total() }}</span> options found</small></h2>
<p>{{ $dates }}　|　{{ $search['travellers'] }} travellers</p>
@if($flight)<div class="vtabs" id="week"><b>Fare Calendar</b>@foreach(range(-3,3) as $day)
@php($when=Carbon\Carbon::parse($search['departure'])->addDays($day))
<a @class(['vactive'=>!$day]) href="{{ request()->fullUrlWithQuery(['departure'=>$when->toDateString(),'return'=>empty($search['return'])?null:Carbon\Carbon::parse($search['return'])->addDays($day)->toDateString()]) }}">{{ $when->format('D, j M') }}<br>₹{{ number_format($items->min('price')??0) }}</a>@endforeach</div>@endif
@if($flight)<button hidden data-compare class="button">Compare selected flights</button>@endif
@foreach($items as $item)
<article id="offer-{{ $item->id }}" data-name="{{ $item->title }}" data-rating-value="{{ $item->meta['rating']??0 }}" data-features="{{ implode('|',$item->meta['amenities']??[]) }}" data-hour="{{ (int)substr($item->meta['departure_time']??'00',0,2) }}" class="box fare {{ $flight?'airline':'' }}" data-price="{{ $item->price }}" data-provider="{{ $hotel?$item->title:$item->provider }}" data-stops="{{ $item->meta['stops']??'' }}">
@if(!$flight)<img src="{{ asset('images/'.(in_array($item->type,['train','bus'])?'travel/'.($item->type==='train'?['bluetrain','goldtrain','trainhero','redtrain']:['bushero','purplebus','whitebus','redbus'])[$loop->index%4].'.jpg':ltrim($item->image??'travel/hotel.jpg','/'))) }}" alt="{{ $item->title }}" loading="lazy">@endif
<div><h3>@if($flight)<span class="airlogo"><x-glyph name="Plane"/></span> @endif{{ $flight?$item->provider:$item->title }}</h3>
@if($flight)<small>{{ $item->title }}</small><div class="schedule"><b>{{ $item->meta['departure_time'] }}</b><span>{{ $item->meta['duration'] }}<br>──── <x-glyph name="Plane"/> ────<br>{{ $item->meta['stops'] }}</span><b>{{ $item->meta['arrival_time'] }}</b></div>
@elseif(in_array($item->type,['bus','train'])&&isset($item->meta['departure_time']))
@php($arrival=Carbon\Carbon::parse($item->meta['departure_time'])->addMinutes((int)($item->meta['duration']??0)*60+(preg_match('/(\d+)m/',$item->meta['duration']??'',$parts)?(int)$parts[1]:0)))
<div class="trip-times"><span><b>{{ $item->meta['departure_time'] }}</b>{{ $item->origin }}</span><span><x-glyph name="Clock"/> {{ $item->meta['duration']??'' }} →</span><span><b>{{ $arrival->format('H:i') }} {{ $arrival->isTomorrow()?'+1':'' }}</b>{{ $item->destination }}</span></div>
@else<p>{{ $item->meta['departure_time']??'' }}　{{ $item->destination }}　{{ $item->meta['duration']??'' }}　{{ $item->meta['theme']??'' }}</p>@if($hotel)<span style="color:#ea7400">★</span> {{ $item->meta['rating'] }}　·　{{ $item->meta['room'] }}@endif @endif
<p class="perks">{{ implode('　 ·　',$item->meta['amenities']??($flight?['Cabin baggage','Meals','Economy']:[])) }}</p></div>
<div>@if($flight)<label><input type="checkbox" data-pick> Compare</label>@endif
<button data-target="/book/{{ $item->id }}" data-heart="{{ $item->title }}" aria-label="Save {{ $item->title }}">♡</button>
<h3>₹{{ number_format($item->price) }}</h3><small>per {{ $hotel?'night':'traveller' }}</small><br>
<a class="button" href="{{ route('selection',['item'=>$item]+Arr::only($search,['departure','return','travellers'])) }}">{{ $hotel?'View Details':(in_array($item->type,['train','bus'])?'Select Seats':'Book Now') }} →</a>
@if($flight)<button data-details>View Details <x-glyph name="ChevronDown"/></button>@endif</div></article>
@endforeach
<div class="panel" data-empty @if($items->count()) hidden @endif>No matches. Try changing your filters or <a href="/explore">explore destinations</a>.</div>
@if($items->hasPages())<nav class="result-pages" aria-label="Results pages">@if(!$items->onFirstPage())<a href="{{ $items->previousPageUrl() }}">← Previous</a>@endif
@foreach(range(1,$items->lastPage()) as $page)<a @if($items->currentPage()===$page) aria-current="page" @endif href="{{ $items->url($page) }}">{{ $page }}</a>@endforeach
@if($items->hasMorePages())<a href="{{ $items->nextPageUrl() }}">Next →</a>@endif</nav>@endif
@if($items->count()&&$search['type']==='train')
<form class="vbox coach-preview" action="{{ route('selection',$items->first()) }}">
@foreach(Arr::only($search,['departure','return','travellers']) as $key=>$value)<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endforeach
<div><h3>Coach Preview — {{ $items->first()->title }}</h3><div class="vberth"><img class="vpic" src="/images/travel/berthhero.jpg" alt="Sleeper compartment">
@foreach(['U1','U2','M1','M2','L1','L2'] as $seat)<button type="button" aria-pressed="{{ $seat==='L1'?'true':'false' }}" data-preview-seat="{{ $seat }}" style="left:{{ $loop->odd?12:78 }}%;top:{{ 14+intdiv($loop->index,2)*31 }}%">{{ $seat }}</button>@endforeach
</div></div>
<div class="vstack"><h3>Choose Preferences</h3><label>Berth<select name="berth">@foreach(['L1','L2','M1','M2','U1','U2'] as $seat)<option value="{{ $seat }}">{{ $seat }} · {{ ['L'=>'Lower','M'=>'Middle','U'=>'Upper'][$seat[0]] }}</option>@endforeach</select></label>
<label>Coach<select name="coach">@foreach(['B5','B4','B3','B2','B1'] as $coach)<option>{{ $coach }}</option>@endforeach</select></label><button class="vbtn">View Coach Layout →</button></div>
<div class="vbox vstack"><h3>Booking Summary</h3><b><x-glyph name="TrainFront"/> {{ $items->first()->title }}</b>{{ $search['origin'] }} → {{ $city }}<span><x-glyph name="CalendarDays"/> {{ $dates }}</span><b>{{ $search['travellers'] }} travellers</b><strong>₹{{ number_format($items->first()->price*$search['travellers']) }} before tax</strong><button class="vbtn" formaction="{{ route('bookings.checkout',$items->first()) }}">Continue Booking →</button></div></form>
@endif
</div>
@if($map)<aside class="vbox" data-bali><h3><x-glyph name="Map"/> Map View　<small>Illustrative</small></h3><div class="stay-map"><div class="map-inner"><x-route-map region="Bali"/>
@foreach($items as $item)<button data-marker="{{ $item->id }}" style="left:{{ [8,50,35,20,54,30,50,5][$loop->index] }}%;top:{{ [11,27,49,58,19,67,83,36][$loop->index] }}%">₹{{ number_format($item->price) }}</button>@endforeach</div>
<div class="map-buttons"><button data-mapzoom="1.2">+</button><button data-mapzoom=".8">−</button><button data-mapzoom="1">⌖</button><button data-full>⛶</button></div>
<div data-mapcard hidden></div></div>
</aside>@endif
</section>
@if($flight)
<section class="vbanner" style="--bg:url(/images/travel/flight.jpg)"><h2>Need a Different Date?</h2><p>View fares for nearby dates and find a better deal.</p><a class="vbtn" href="#week">Explore Fare Calendar →</a></section>
@elseif($search['type']==='bus')
<section class="vbanner" style="--bg:url(/images/travel/bushero.jpg)"><h2>Plan Your Bus Journey<br>with IndYatra</h2><a class="vbtn" href="/buses">Explore Bus Routes →</a></section>
@endif
@endsection
