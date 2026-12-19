@extends('layouts.voy')
@section('hero')
<x-pano photo="lagoon" title="Travel More with Great Offers" tag="Offers Marketplace" desc="Exclusive deals on flights, hotels, trains, buses and holiday packages, all in one place."><x-slot:actions><div class="vrow"><x-glyph name="Ticket"/> Best Travel Deals <x-glyph name="Gift"/> Easy Coupons <x-glyph name="CalendarDays"/> Multiple Options</div></x-slot:actions></x-pano>
@endsection
@section('content')
<div class="vtabs">@foreach(['All Offers','Flights','Hotels','Trains','Buses','Holidays'] as $label)<button data-filterby="{{ $loop->first?'':$label }}" @class(['vactive'=>$loop->first])><x-glyph :name="['Ticket','Plane','BedDouble','TrainFront','Bus','Palmtree'][$loop->index]"/> {{ $label }}</button>@endforeach</div>
<section class="offer-image-row" aria-label="Featured travel deals">
@foreach([['Flights','Save up to ₹5,000','flight.jpg','/flights'],['Hotels','Save 15% on stays','balipool.jpg','/hotels'],['Trains','Save up to ₹750','trainhero.jpg','/trains'],['Holidays','Save up to ₹10,000','sea.jpg','/search?type=package&destination=Greece']] as [$label,$deal,$image,$url])
<a class="offer-image-tile" href="{{ $url }}"><img src="/images/travel/{{ $image }}" alt="{{ $label }} travel offer"><span class="offer-image-shade"></span><span class="offer-image-copy"><small>Featured deal</small><strong>{{ $label }}</strong><span>{{ $deal }}</span></span><span class="offer-image-arrow" aria-hidden="true">→</span></a>
@endforeach
</section>
<h2>Featured Offers for You</h2>
<div class="vgrid">@foreach([['Flights','flight','FLY25','25% off up to ₹5,000','plane'],['Hotels','hotel','STAY15','Flat 15% off','balipool'],['Trains','train','TRAIN750','10% off up to ₹750','trainhero'],['Buses','bus','BUS15','Flat 15% off','bushero'],['Holidays','package','HOLIDAY10','10% off up to ₹10,000','sea']] as [$label,$kind,$code,$desc,$img])
<article class="vbox vstack" data-section="{{ $label }}"><img class="vpic" src="/images/travel/{{ $img }}.jpg" alt=""><h3>{{ $label }} · {{ $desc }}</h3><button class="vbtn pale" data-kind="{{ $kind }}" data-code="{{ $code }}">Apply {{ $code }}　⧉</button><details><summary>View terms</summary>Applies to the base price before tax and extras on {{ strtolower($label) }}. One code per booking.</details><a class="vbtn" href="{{ $kind==='package'?'/search?type=package&destination=Greece':'/'.strtolower($label) }}">Book {{ $label }} Now →</a></article>@endforeach</div>
<h2>How to Redeem Your Offer</h2><div class="vgrid">@foreach(['Ticket'=>'Apply a code above','CalendarDays'=>'Select a journey and dates','BadgeCheck'=>'Review your savings at checkout'] as $icon=>$step)<div class="vbox"><x-glyph :name="$icon"/>　<b>{{ $step }}</b></div>@endforeach</div>
@endsection
