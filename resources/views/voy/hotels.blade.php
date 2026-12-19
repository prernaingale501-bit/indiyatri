@extends('layouts.voy')
@section('hero')
<x-pano photo="lagoon" tag="IndiYatra Hotels" title="Find & Book Hotels Worldwide" desc="From luxury resorts to cozy city stays, discover great places to stay."><x-slot:actions><div class="vrow"><x-glyph name="BedDouble"/> Wide selection <x-glyph name="ShieldCheck"/> Secure booking <x-glyph name="Headphones"/> Travel support</div></x-slot:actions><div class="stay-scenes" aria-label="Hotel scenery">@foreach(['lagoon'=>'Oceanfront','balipool'=>'Resorts','suitehero'=>'Suites'] as $stayPhoto=>$name)<button data-stay-scene="{{ $stayPhoto }}" aria-pressed="{{ $loop->first?'true':'false' }}">{{ $name }}</button>@endforeach</div></x-pano>
@endsection
@section('content')
@include('voy.query',['type'=>'hotel'])
<div class="vtabs trust">@foreach(['Globe'=>'Destinations','Luggage'=>'Manage Booking','Ticket'=>'Offers','BookOpen'=>'Visa & Travel Info','BellRing'=>'Support'] as $icon=>$name)<a href="{{ ['/countries','/my-trips','/offers','/visa','/support'][$loop->index] }}"><x-glyph :name="$icon"/>{{ $name }}</a>@endforeach</div>
@include('voy.coupons',['label'=>'Hotel Offers for Your Next Stay'])
<x-deck title="Popular Places to Stay" :cards="collect(['Bali'=>'hotel','Maldives'=>'sea','Dubai'=>'dubai','Singapore'=>'singaporebay','Phuket'=>'resort'])->map(fn($pic,$city)=>[$city,$pic,'/search?type=hotel&destination='.$city])->all()"/>
<x-deck title="Villas & Resorts Collections" :cards="[['Private Villas','villa','/search?type=hotel&stay=Villas'],['Beach Resorts','pool','/search?type=hotel&stay=Resorts'],['Island Villas','sea','/search?type=hotel&destination=Maldives'],['Mountain Resorts','matterhorn','/search?type=hotel&destination=Switzerland']]"/>
<section class="vbanner" style="--bg:url(/images/travel/suitehero.jpg)"><h2>Preview Your Stay Before You Book</h2><a class="vbtn" href="/book/{{ App\Models\InventoryItem::where('type','hotel')->first()->id }}/tour">Try Hotel Preview →</a></section>
@endsection
