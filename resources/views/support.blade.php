@extends('layouts.voy')
@section('title','Help centre')
@section('hero')
<x-pano photo="valley" title="How can we help?" tag="Travel support" desc="Manage your reservations, check documents or update your itinerary."/>
@endsection
@section('content')
<div class="vgrid">
@foreach([['Luggage','Manage a booking','Review your trips or cancel an eligible booking.','/my-trips'],['FileText','Visa and documents','Review your document checklist.','/visa'],['CalendarDays','Manage itineraries','Open saved plans and change your schedule.','/planner']] as [$icon,$title,$desc,$url])
<a class="vbox vstack" href="{{ $url }}"><x-glyph :name="$icon"/><h3>{{ $title }}</h3>{{ $desc }}<x-glyph name="ArrowRight"/></a>
@endforeach</div>
<h2>Booking questions</h2>
<div class="vbox vstack">
<details open><summary>How do payments work?</summary><p>This local preview records sample reservations. It does not collect card details, charge a payment method or issue a travel ticket.</p></details>
<details><summary>Where can I find my confirmation?</summary><p>Open My Trips with the same account or browser you used to book. Select your reservation to view its details.</p></details>
<details><summary>How can I check entry requirements?</summary><p>Confirm the latest requirements with the destination’s embassy before booking. <a href="https://www.mea.gov.in/foreign-representatives-in-india.htm">Find a foreign mission in India →</a></p></details>
</div>
@endsection
