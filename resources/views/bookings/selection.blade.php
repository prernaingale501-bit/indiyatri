@extends('layouts.voy')
@php
$type=$item->type;
$mode=request()->routeIs('tour')?'tour':(request()->routeIs('seats')?'seats':$type);
[$title,$photo,$summary]=match($mode){
'flight'=>['Flight Details & Fare Selection','cumulus','Review your flight, choose the right fare and continue your booking.'],
'seats'=>['Select Your Seat','business','Explore the aircraft and find your preferred seat.'],
'hotel'=>[$item->title,['Bali'=>'balipool','Maldives'=>'lagoon','Lucerne'=>'matterhorn','France'=>'lavender-fields','Tokyo'=>'tokyoblue','India'=>'ladakh','Dubai'=>'dubai','Singapore'=>'singaporebay'][$item->destination]??'suitehero','Discover your stay in '.$item->destination.'.'],
'tour'=>['Hotel Walkthrough','lagoon','Explore the room, view amenities and book your stay.'],
'train'=>['Train Coach & Berth Preview','trainhero','Explore a train compartment, choose your coach and berth.'],
'bus'=>['Bus Seat & Sleeper Selection','bushero','Select your preferred sleeper for a comfortable journey.'],
default=>[$item->title,str_starts_with($item->photo,'travel/')?basename($item->photo,'.jpg'):'atlas',$item->destination.' · '.$item->provider]};
@endphp
@section('hero')
<x-pano :title="$title" :photo="$photo" :desc="$summary" :tag="'Book　›　'.ucfirst($type)"><x-slot:actions><div class="vrow"><x-glyph name="MapPin"/>{{ $item->destination }}　<x-glyph name="CalendarDays"/>{{ $context['departure'] }}　<x-glyph name="Users"/>{{ $context['travellers'] }} travellers</div></x-slot:actions></x-pano>
@endsection
@section('content')
<form id="choice" data-booking-view="{{ $mode }}" data-base="{{ $item->price }}" data-type="{{ $type }}" action="{{ $mode==='flight'?route('seats',$item):route('bookings.checkout',$item) }}">
@if($type!=='hotel')
<div class="vbox vrow itinerary-line"><b><x-glyph :name="match($type){'flight'=>'Plane','hotel'=>'BedDouble','train'=>'TrainFront','bus'=>'Bus',default=>'Compass'}"/>　{{ $item->title }}</b><label>{{ $type==='hotel'?'Check-in':'Departure' }}<input type="date" name="departure" required value="{{ $context['departure'] }}"></label>
@if($type==='hotel'||!empty($context['return']))<label>{{ $type==='hotel'?'Check-out':'Return' }}<input name="return" required type="date" value="{{ $context['return']??Carbon\Carbon::parse($context['departure'])->addDays(3)->toDateString() }}"></label>@endif
<label>Travellers<select name="travellers">@foreach(range(1,9) as $n)<option @selected($context['travellers']==$n)>{{ $n }}</option>@endforeach</select></label>
<a href="{{ route('search',['type'=>$type,'destination'=>$item->destination,'origin'=>$item->origin]+Arr::only($context,['departure','return','travellers'])) }}">Change {{ ucfirst($type) }} →</a></div>
@endif
<br>
<div class="vsplit" style="--cols:{{ in_array($mode,['seats','bus','train'])?'1.35fr 1.14fr .85fr':'2.5fr 1fr' }}">
@if($mode==='flight')
<div class="vbox"><h2>Your Selected Flight</h2><div class="vrow"><h2>{{ $item->meta['departure_time'] }}<br>{{ $item->origin }}</h2><div>{{ $item->meta['duration'] }}<br><x-glyph name="Plane"/><br>{{ $item->meta['stops'] }}</div><h2>{{ $item->meta['arrival_time'] }}<br>{{ $item->destination }}</h2><b>{{ $item->provider }}</b></div>
<div>@include('bookings.aircraft',['compact'=>true])</div>
<div class="vrow"><x-glyph name="Luggage"/>Cabin Baggage <x-glyph name="Utensils"/>Meals Included <x-glyph name="Video"/> Entertainment</div></div>
@elseif(in_array($mode,['seats','train','bus']))
<div class="vbox vstack"><h2>{{ ['seats'=>'3D Aircraft Explorer','train'=>'Preview Compartment','bus'=>'Selected Bus'][$mode] }}</h2>
@if($mode==='seats')
@include('bookings.aircraft')
@else
<div class="vberth"><img class="vpic" style="height:23vw;min-height:220px" src="/images/travel/{{ $mode==='train'?'berthhero':'sleeper' }}.jpg" alt="Sleeper view">
@if($mode==='train')@foreach(['U1','U2','M1','M2','L1','L2'] as $seat)<button type="button" data-berth="{{ $seat }}" style="left:{{ $loop->odd?15:75 }}%;top:{{ 16+intdiv($loop->index,2)*30 }}%">{{ $seat }}</button>@endforeach @endif</div>
<div class="sleeper-scene" hidden><canvas aria-label="Select your berth in 3D"></canvas><output></output><div><button type="button" data-aisle>Aisle</button><button type="button" data-sleep-focus>My berth</button><button type="button" data-sleep-full aria-label="Fullscreen"><x-glyph name="Maximize"/></button></div></div>
<div class="vrow"><button type="button" data-show="{{ $photo }}">Exterior ↗</button><button type="button" class="vbtn" data-sleep>3D tour</button><button type="button" data-show="{{ $mode==='train'?'berthhero':'sleeper' }}">Interior ↗</button></div>
@endif</div>
<div class="vbox vstack"><h2>{{ $mode==='seats'?'Select a Seat':'Select Your Berth' }}</h2><small>Lead traveller preference · {{ $mode==="seats"?"Grey is unavailable":"Unavailable berths are pink" }}</small>
@if($mode==='seats')
<div class="seat-guide"><x-glyph name="Armchair"/>　A B C　　 D E F　　 G H J</div><div class="vrows">@foreach(range(10,42) as $number)<div><b>{{ $number }}</b>@foreach(str_split('ABCDEFGHJ') as $letter)
@php($seat=$number.$letter)
<label><input type="radio" name="seat" aria-label="Seat {{ $seat }}" value="{{ $seat }}" @disabled(in_array($seat,['11D','12C','14J'])) @checked(($context['seat']??'20E')===$seat)><span>{{ $letter }}</span></label>@endforeach</div>@endforeach</div>
@else
@if($mode==='train')<label>Coach<select name="coach">@foreach(['B5','B4','B3','B2','B1'] as $coach)<option @selected(($context['coach']??'B5')===$coach)>{{ $coach }}</option>@endforeach</select></label>@endif
@foreach($type==='bus'?['U'=>'Upper Deck','L'=>'Lower Deck']:['U'=>'Upper','M'=>'Middle','L'=>'Lower'] as $char=>$level)
<b>{{ $level }}</b><div class="vgrid vbeds" style="--n:{{ $type==='bus'?5:6 }}">@foreach(range(1,$type==='bus'?10:6) as $num)
@php($seat=$char.$num)
<label><input type="radio" name="berth" value="{{ $seat }}" @disabled(in_array($seat,['U6','L8','M6'])) @checked($seat===($context['berth']??($mode==='bus'?'L3':'L1')))><span>{{ $seat }}</span></label>@endforeach</div>@endforeach
@endif</div>
@elseif($type==='hotel')
@php($roomPhotos=['suitehero'=>'Bedroom','balipool'=>'Terrace','suite'=>'Suite','pool'=>'Pool','villa'=>'Villa'])
<div class="vstack hotel-photos"><div class="vroom"><img draggable="false" src="/images/travel/{{ $mode==='tour'?'suitehero':'balipool' }}.jpg" alt="Resort preview"><div><button type="button" data-zoom="-.25">−</button> Drag to look around <button type="button" data-zoom=".25">+</button><button type="button" data-expand aria-label="Fullscreen"><x-glyph name="Maximize"/></button></div></div>
<div class="vgrid" style="--n:5">@foreach($roomPhotos as $img=>$name)<button type="button" data-roompic="{{ $img }}" aria-pressed="{{ $img===($mode==='tour'?'suitehero':'balipool')?'true':'false' }}"><img class="vpic" style="height:5vw;min-height:52px" src="/images/travel/{{ $img }}.jpg" alt="">{{ $name }}</button>@endforeach</div></div>
@else
<div class="vbox"><img class="vpic" style="height:25vw" src="/images/{{ $item->photo }}" alt=""><h2>{{ $item->title }}</h2>{{ $item->meta['theme']??$item->meta['duration']??'' }} @if($item->title==='Japan in bloom')<a href="/holidays/japan">View Full Itinerary →</a>@endif</div>
@endif
<aside class="vbox vstack"><h2>{{ match($mode){'hotel','tour'=>'Book Your Stay','seats'=>'Your Selected Seat','flight'=>'Selected Fare Summary',default=>'Booking Summary'} }}</h2>
@if($mode==='seats')<img class="vpic" src="/images/travel/business.jpg" alt="Cabin seating"><button type="button" class="vbtn pale" data-focus-seat><x-glyph name="Armchair"/> View selected seat</button>@endif
@if($type==='hotel')
<div class="vbox vrow itinerary-line"><b><x-glyph :name="match($type){'flight'=>'Plane','hotel'=>'BedDouble','train'=>'TrainFront','bus'=>'Bus',default=>'Compass'}"/>　{{ $item->title }}</b><label>{{ $type==='hotel'?'Check-in':'Departure' }}<input type="date" name="departure" required value="{{ $context['departure'] }}"></label>
@if($type==='hotel'||!empty($context['return']))<label>{{ $type==='hotel'?'Check-out':'Return' }}<input name="return" required type="date" value="{{ $context['return']??Carbon\Carbon::parse($context['departure'])->addDays(3)->toDateString() }}"></label>@endif
<label>Travellers<select name="travellers">@foreach(range(1,9) as $n)<option @selected($context['travellers']==$n)>{{ $n }}</option>@endforeach</select></label>
<a href="{{ route('search',['type'=>$type,'destination'=>$item->destination,'origin'=>$item->origin]+Arr::only($context,['departure','return','travellers'])) }}">Change {{ ucfirst($type) }} →</a></div>
@else<strong>{{ $item->title }}</strong>@endif<div>{{ $item->origin?$item->origin.' → ':'' }}{{ $item->destination }}</div><hr><b data-seat></b><span data-cabin></span>
@if(in_array($mode,['train','bus']))
<span><x-glyph name="Clock"/> {{ $item->meta['departure_time']??'' }} · {{ $item->meta['duration']??'' }}</span>
<span><x-glyph name="BedDouble"/> <span data-deck></span></span>
@endif @if($mode==='flight')<div class="fare-info vstack"><b><x-glyph name="CalendarDays"/> {{ $context['departure'] }}</b><span><x-glyph name="Users"/> <span data-passengers></span></span><span><x-glyph name="Luggage"/> <span data-weight></span> checked baggage</span><span><x-glyph name="Utensils"/> Meals included</span></div>@endif<span>Subtotal before tax</span><h2 data-amount></h2><button class="vbtn">{{ $mode==='flight'?'Select Your Seat':'Continue Booking' }} →</button>
@if($type==='hotel')@if($mode==='tour')<a href="{{ route('selection',['item'=>$item]+$context) }}">Property details →</a>@else<button type="submit" formaction="{{ route('tour',$item) }}">Room walkthrough →</button>@endif<a href="#rooms">Compare Room Rates ↓</a>@endif</aside></div>
@if($type==='flight')
<h2>{{ $mode==='seats'?'Choose a Seat Category':'Choose Your Fare' }} <button class="vlink" type="button" data-benefits>Compare Fare Benefits →</button></h2><div class="vgrid fare-options">@foreach(['Economy','Premium Economy','Business'] as $i=>$name)
<label class="vbox voption"><input type="radio" name="fare" value="{{ $i }}" @checked(($context['fare']??0)==$i)> <b>{{ $name }}</b> <h3>₹{{ number_format(round($item->price*(1+$i*.5))) }} per traveller</h3>@if($mode!=='seats')<hr><x-glyph name="Luggage"/> Checked Baggage　{{ [20,40,50][$i] }} kg<hr><x-glyph name="ShoppingBag"/> Cabin baggage　7 kg<hr><x-glyph name="Utensils"/> Meals　 Included<hr><x-glyph name="Video"/> In-flight entertainment<hr><x-glyph name="Armchair"/> {{ ['Standard seat','Extra legroom','Priority boarding'][$i] }}@endif</label>@endforeach</div>
@elseif($type==='hotel')
<div class="vtabs"><a href="#rooms">Rooms & Rates</a><a href="#amenities">Amenities</a><button type="button" data-dining>Dining</button><button type="button" data-heart="{{ $item->title }}">♡</button><button type="button" data-share>Share</button></div>
<div id="amenities" class="vsplit"><div class="vbox"><h3>About the Property</h3><p>{{ $item->title }} · {{ $item->destination }}</p><x-glyph name="BedDouble"/> {{ $item->meta['room'] }}　 ★ {{ $item->meta['rating'] }}</div>
<div class="vbox"><h3>Top Amenities</h3><div class="vgrid">@foreach($item->meta['amenities'] as $amenity)<div class="vtiles"><x-glyph :name="['Pool'=>'Waves','Wi-Fi'=>'Globe','Spa'=>'Flower2','Breakfast'=>'Coffee','Restaurant'=>'Utensils','Gym'=>'Zap'][$amenity]??'BadgeCheck'"/>{{ $amenity }}</div>@endforeach</div></div></div>
<h2 id="rooms">{{ $mode==='tour'?'Explore More Rooms':'Rooms & Rates' }}</h2><div class="vstack room-options">@foreach($rooms as $i=>$room)
<label class="vbox voption"><div class="vrow"><img class="vpic" style="width:28%" src="/images/travel/{{ ['suite','suitehero','sleep','villa'][$i] }}.jpg" alt=""><b>{{ $room }}<br><x-glyph name="Users"/> Up to 2 guests</b>@if($mode!=='tour')<small><x-glyph name="BedDouble"/> {{ $item->meta['room'] }}<br><x-glyph name="MapPin"/> {{ $item->destination }}</small>@endif<span>₹{{ number_format($item->price+$supplements[$i]) }} per night</span><span><input type="radio" data-price="{{ $supplements[$i] }}" name="room" value="{{ $i }}" @checked(($context['room']??0)==$i)> Select Room</span></div></label>@endforeach</div>
@else
<h2>Journey Details</h2><div class="vtabs">@foreach($item->meta['amenities']??[$item->provider,$item->destination] as $name)<span><x-glyph :name="['BedDouble','Snowflake','Zap','Coffee','ShieldCheck','BookOpen','Headphones'][$loop->index%7]"/> {{ $name }}</span>@endforeach</div>
@endif
@if($mode==='seats')
<h2>Add Flexible Options</h2>
<div class="vgrid seat-extras" style="--n:4">
@foreach(['Baggage'=>['Luggage',2400],'Meals'=>['Utensils',500],'Transfers'=>['Car',2800],'Insurance'=>['ShieldCheck',1199]] as $extra=>[$icon,$amount])
<label class="vbox vrow voption"><x-glyph :name="$icon"/><span><b>{{ $extra }}</b><br>₹{{ number_format($amount) }} per traveller</span><input type="checkbox" name="options[]" value="{{ $extra }}" data-seat-cost="{{ $amount }}"></label>
@endforeach
</div>
<x-deck title="Other Popular Flights" href="/flights" :cards="[['DEL → TYO','tokyo','/search?type=flight&origin=Delhi&destination=Tokyo'],['BOM → SIN','singaporebay','/search?type=flight&origin=Mumbai&destination=Singapore'],['BLR → DXB','dubai','/search?type=flight&origin=Bengaluru&destination=Dubai'],['HYD → BKK','bangkok','/search?type=flight&origin=Hyderabad&destination=Bangkok']]"/>
@endif
@if($alternatives->isNotEmpty())
<h2>Similar {{ ucfirst($type) }} Options <a href="{{ route('search',['type'=>$type,'destination'=>$item->destination,'origin'=>$item->origin]+Arr::only($context,['departure','return','travellers'])) }}">View all →</a></h2>
@foreach($alternatives as $alternative)
<div class="vbox vrow other-ride">
<img class="vpic" src="/images/travel/{{ ($mode==='bus'?['whitebus','purplebus']:['bluetrain','goldtrain'])[$loop->index] }}.jpg" alt="">
<b>{{ $alternative->title }}</b>
<span><x-glyph name="Clock"/> {{ $alternative->meta['departure_time']??'' }}　·　{{ $alternative->meta['duration']??'' }}</span>
<strong>₹{{ number_format($alternative->price) }}</strong>
<button class="vbtn" formaction="{{ route('selection',$alternative) }}">Select →</button>
</div>
@endforeach
@endif
@if(!in_array($mode,['seats','train','bus','flight','hotel','tour']))<br><button class="vbtn">{{ $mode==='flight'?'Continue to Seat Selection':'Continue to Traveller Details' }} →</button>@endif</form>
@endsection
