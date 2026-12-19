@extends('layouts.voy')
@section('hero')
<x-pano :photo="match($item->type){'flight'=>'cumulus','bus'=>'bushero','train'=>'trainhero','hotel'=>'lagoon',default=>['Japan'=>'fujilake','India'=>'ladakh','Indonesia'=>'bali','Switzerland'=>'matterhorn','France'=>'lavender-fields'][$item->destination]??'earth-space-hero.png'}" title="Complete Your Booking" :tag="'Book　›　'.ucfirst($item->type).'　›　Traveller Details'" desc="Add traveller details, choose add-ons and review your trip."/>
@endsection
@section('content')
<div class="vtabs"><a href="#names"><x-glyph name="Users"/> Traveller Details & Add-ons</a><a href="#review"><x-glyph name="FileText"/> Review Booking</a><span><x-glyph name="BadgeCheck"/> Booking Confirmation</span></div>
<form id="checkout" action="{{ route('bookings.store',$item) }}" method="POST" class="vsplit" data-subtotal="{{ $subtotal }}" data-kind="{{ $item->type }}" data-destination="{{ $item->destination }}" data-property="{{ $item->title }}">@csrf
@foreach(Arr::except($context,['seat']) as $field=>$value)<input type="hidden" name="{{ $field }}" value="{{ $value }}">@endforeach
<div class="vstack" id="names"><h2>Traveller Details</h2>
@foreach(range(1,(int)$context['travellers']) as $num)
<div class="vbox"><h3><x-glyph name="UserRound"/> Traveller {{ $num }} {{ $num===1?'· Primary':'' }}</h3><label>Full name<input name="traveller_names[]" required maxlength="120" value="{{ old('traveller_names.'.($num-1),$num===1?auth()->user()?->name:'') }}"></label></div>
@endforeach
<a class="vlink" href="{{ route('selection',['item'=>$item]+$context) }}">Change trip or traveller count →</a>
<div class="vbox"><h2>Contact Details</h2><div class="vgrid"><label>Name<input required name="contact_name" maxlength="120" value="{{ old('contact_name',auth()->user()?->name) }}"></label><label>Email Address<input type="email" required name="contact_email" value="{{ old('contact_email',auth()->user()?->email) }}"></label><label>Mobile Number<input name="contact_phone" type="tel" value="{{ old('contact_phone') }}"></label></div></div>
<h2>Add-ons　<small>(optional, per traveller)</small></h2><div class="vgrid" style="--n:4">@foreach(['Meals'=>500,'Transfers'=>2800,'Insurance'=>1199]+($item->type==='flight'?['Baggage'=>2400]:[]) as $extra=>$price)
<label class="vbox voption"><img class="vpic" src="/images/travel/{{ ['sushi','bushero','visahero','seats'][$loop->index] }}.jpg" alt=""><br><input type="checkbox" name="extras[]" value="{{ $extra }}" data-extra="{{ $price }}" @checked(in_array($extra,old('extras',$options)))> {{ $extra }}<br>₹{{ $price }}</label>@endforeach</div>
<div class="vbox vstack" id="review"><h2>Review Booking</h2><label>Payment preference<select name="payment_method">@foreach(['upi'=>'UPI','card'=>'Card','bank'=>'Net Banking','pay_later'=>'Pay later'] as $value=>$label)<option value="{{ $value }}">{{ $label }}</option>@endforeach</select></label>
<label><input type="checkbox" required name="terms" value="1"> I understand this is a demo reservation. No charge will be made or ticket issued.</label><button class="vbtn">Confirm Booking →</button></div></div>
<aside class="vbox vstack"><h2>Your Booking Summary</h2>@if($item->type==='flight')
<div>@include('bookings.aircraft',['compact'=>true])</div>
<label>Lead traveller seat<select name="seat" data-flight-seat>
<option value="">No preference</option>
@foreach(range(10,42) as $row)
<optgroup label="Row {{ $row }}">@foreach(str_split('ABCDEFGHJ') as $letter)
@php($code=$row.$letter)
<option value="{{ $code }}" @disabled(in_array($code,['11D','12C','14J']) || ($row<14?2:($row<20?1:0))!==(int)($context['fare']??0)) @selected(old('seat',$context['seat'])===$code)>{{ $code }} · {{ str_contains('AJ',$letter)?'Window':(str_contains('CDFG',$letter)?'Aisle':'Middle') }}</option>
@endforeach</optgroup>@endforeach</select></label>
@else<img class="vpic" src="/images/{{ $item->photo }}" alt="">@endif<h3>{{ $item->title }}</h3>
<b>{{ $context['departure'] }}　{{ $context['return'] }}</b><p>{{ $context['travellers'] }} travellers</p>
@if($item->type==='hotel'){{ $room }}@endif
@if($item->type==='flight'){{ ['Economy','Premium Economy','Business'][$context['fare']??0] }}@endif
{{ $context['coach']??'' }}　{{ $context['berth']??'' }}
<hr><label>Offer code<input name="promo" placeholder="Enter code" maxlength="20"></label><span data-discount></span><div class="vrow">Base price<b>₹{{ number_format($subtotal) }}</b></div>
<div class="vrow">Add-ons<b data-extras>₹0</b></div><div class="vrow">Taxes & Fees<b data-tax>₹{{ number_format(round($subtotal*.05)) }}</b></div><hr><div class="vrow">Total Payable<h3 data-total>₹{{ number_format($subtotal+round($subtotal*.05)) }}</h3></div><a class="vbtn" href="#review">Review Booking →</a></aside></form>
@endsection
