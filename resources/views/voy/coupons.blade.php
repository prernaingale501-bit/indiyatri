<h2>{{ $label??'Travel Offers for Your Next Trip' }} <a href="/offers">View All Offers　→</a></h2>
@php
$coupons=match(request()->segment(1)){
 'flights'=>[['flight','FLY25','Up to ₹5,000 off','flight'],['fujilake','JAPAN10','Up to ₹8,000 off','flight'],['sea','TRAVEL15','Up to 15% off','flight']],
 'hotels'=>[['balipool','HOTEL10','Up to ₹5,000 off','hotel'],['lagoon','STAY15','Up to 15% off','hotel'],['villa','RESORT15','Up to 15% off','hotel']],
 default=>[['flight','FLY25','Up to ₹5,000 off','flight'],['suite','STAY15','Up to 15% off','hotel'],['sea','HOLIDAY10','Up to ₹10,000 off','package']]};
@endphp
<div class="vgrid">@foreach($coupons as [$img,$code,$msg,$kind])
<div class="vcoupon"><img src="/images/travel/{{ $img }}.jpg" alt=""><div><button data-code="{{ $code }}" data-kind="{{ $kind }}"><b>{{ $code }}　⧉</b></button><b>{{ $msg }}</b>{{ match($code){'JAPAN10'=>'on Tokyo flights','RESORT15'=>'on resort stays',default=>'on '.$kind.' bookings'} }}<br><button class="vbtn orange" data-code="{{ $code }}" data-kind="{{ $kind }}">Apply Code</button></div></div>@endforeach</div>
