@extends('layouts.voy')
@section('title','Trip confirmation')
@section('hero')
@php($item=$booking->item)
<x-pano :photo="match($item->type){'flight'=>'cumulus','bus'=>'bushero','train'=>'trainhero','hotel'=>'lagoon',default=>['Japan'=>'fujilake','India'=>'ladakh','Indonesia'=>'bali','Switzerland'=>'matterhorn','France'=>'lavender-fields'][$item->destination]??'earth-space-hero.png'}" :title="$booking->status==='confirmed'?'Journey Confirmed!':'Booking Cancelled'" tag="Booking Confirmation" desc="Demo reservation. No ticket issued or payment taken."/>
@endsection
@section('content')
<div class="vbox vrow" style="background:linear-gradient(135deg,white,#c5fff0)"><h2>Your {{ $item->destination }} journey is {{ $booking->status }}</h2><button class="vbtn" data-copyref="{{ $booking->reference }}">Copy　{{ $booking->reference }}</button></div>
<div class="vtabs"><a href="/my-trips">My Trips</a><a href="#ticket">Booking Details</a><a href="#payment">Payment Summary</a><a href="/support">Support</a></div>
<section class="vstack" id="trip">

<div class="vrow vbox">
<img width="250" src="/images/{{ $item?->photo }}" alt="">
<div><span class="status {{ $booking->status }}">{{ ucfirst($booking->status) }}</span><h2>{{ $booking->details['product'] }}</h2>
{{ $booking->travel_date->format('D, d M Y') }} · {{ $booking->traveller_count }} travellers</div>
<div><button class="button" onclick="window.print()">Print trip summary →</button><p><a href="#ticket">View booking details →</a></p>
<button data-tripshare="{{ $item?->destination }} · {{ $booking->travel_date->format('d M Y') }} · {{ $booking->traveller_count }} travellers">Share trip</button><br>
<a download="itinerary.txt" href="data:text/plain;charset=utf-8,{{ rawurlencode('IndYatra demo itinerary · '.$booking->status."\n".$booking->details['product']."\n".$booking->travel_date->format('d M Y').' – '.$booking->return_date?->format('d M Y')."\n".$booking->traveller_count.' travellers') }}">Download itinerary</a></div></div>
<div class="vgrid" style="--n:2">
<div class="vbox" id="ticket"><img style="width:36%;float:right;border-radius:12px;margin-left:1em" src="/images/{{ $item?->type==='hotel'?'travel/suite.jpg':$item?->photo }}" alt=""><h2>Booking Details</h2>
<h3>{{ $item?->provider }}</h3><p>{{ $booking->details['coach']??'' }}　{{ $booking->details['berth']??'' }}　{{ implode(' · ',$booking->details['extras']??[]) }}</p>@if($item?->type==='flight')<p>{{ ['Economy','Premium Economy','Business'][$booking->details['fare']??0] }}</p><div class="schedule"><b>{{ $item?->origin }}</b><span>{{ $item?->meta['duration']??'' }}<br>──────── ✈ ────────</span><b>{{ $item?->destination }}</b></div>
{{ $item?->meta['departure_time']??'' }}　{{ $booking->details['seat']?'Seat preference '.$booking->details['seat']:'' }} @else<p>{{ $item?->destination }} · {{ $booking->details['room']??$item?->title }}</p>
@if($item?->type==='hotel')<p>{{ ceil($booking->traveller_count/2) }} room(s) · {{ $booking->traveller_count }} guest(s)</p>
<p>{{ implode(' · ',$item->meta['amenities']??[]) }}</p>@endif
@endif</div>
<div class="vbox"><h2>Trip Itinerary ({{ $item?->destination }})</h2><p>{{ $booking->travel_date->format('d M') }}　 {{ $item?->title }}</p>
@if($booking->return_date)
@if($item?->type==='hotel')
@foreach(range(1,3) as $offset)
@if($booking->travel_date->copy()->addDays($offset)->lt($booking->return_date))
<p>{{ $booking->travel_date->copy()->addDays($offset)->format('d M') }}　 {{ $booking->details['room']??'Hotel stay' }}</p>
@endif
@endforeach
@endif
<p>{{ $booking->return_date->format('d M') }}　 {{ $item?->type==='hotel'?'Check-out':'End of trip' }}</p>@endif
<a class="button" href="{{ route('planner.create',['destination'=>$item?->destination]) }}">Build itinerary →</a></div></div>
<div class="vgrid"><div class="vbox"><h3>Traveller Details</h3>@foreach($booking->travellers as $person)<p>◉　{{ $person->name }}</p>@endforeach</div>
<div class="vbox" id="payment"><h3>Payment Summary</h3>@if($booking->details['discount']??0)<p>Offer savings　 ₹{{ number_format($booking->details['discount']) }}</p>@endif Subtotal　 ₹{{ number_format($booking->subtotal) }}<br>Taxes　 ₹{{ number_format($booking->tax) }}<p>Total　 ₹{{ number_format($booking->total) }}</p>Payment preference · {{ strtoupper($booking->payment_method) }}
<p><a download="reservation-summary.txt" href="data:text/plain;charset=utf-8,{{ rawurlencode("IndYatra sample reservation · No payment taken\n".$booking->reference." · ".$booking->status."\n".$booking->details['product']."\nSubtotal INR ".$booking->subtotal."\nTaxes INR ".$booking->tax."\nTotal INR ".$booking->total) }}">Download price breakdown ↓</a></p></div>
<div class="vbox"><h3>Trip Updates</h3><p>{{ $booking->reference }} · {{ ucfirst($booking->status) }}</p><a href="/support">Travel support →</a></div></div>
@if(in_array($item->destination,['Japan','Tokyo']))<div class="vsplit" style="--cols:1.35fr 1fr"><div class="vbox"><h2>Suggested Japan Itinerary <a href="/holidays/japan">View Full Itinerary →</a></h2>@include('voy.days')</div><div class="vstack"><div class="vbox vstack"><h2>Your Documents</h2><a class="vbtn pale" download="Japan-itinerary.txt" href="data:text/plain;charset=utf-8,{{ rawurlencode(implode(PHP_EOL,['Sample Japan itinerary','Day 1 · Arrive in Tokyo','Day 2 · Senso-ji and Tokyo Skytree','Day 3 · Mount Fuji and Lake Kawaguchi','Day 4 · Kyoto by bullet train','Day 5 · Kyoto sightseeing','Day 6 · Osaka','Day 7 · Departure from Osaka'])) }}">Download Itinerary ↓</a><a href="/visa">Check travel documents →</a></div><div class="vbox vstack"><h2>Next Steps</h2><a href="/my-trips">Manage your trip →</a><a href="/tokyo">Explore Tokyo →</a><a href="/experiences">Book experiences →</a></div></div></div>@endif
<x-deck title="Plan Another Trip" :cards="[['Japan','fujilake','/country/japan'],['India','taj','/country/india'],['Indonesia','balipool','/country/indonesia']]"/>
</section>
@endsection
