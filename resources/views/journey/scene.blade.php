@php
[$width,$height]=match($scene){2,3=>[1199,1312],4=>[1024,1536],default=>[1536,1024]};
$views=[1=>'Global Explorer','Japan Overview','Island Explorer','Culture in 3D','Trip Itinerary','Discover Japan'];
$urls=[1=>'/explore','/destinations/japan','/destinations/japan?view=island','/destinations/japan?view=heritage','/destinations/japan?view=itinerary','/destinations/japan?view=discover'];
$planner='/planner?destination=Japan';
$search=fn($type)=>route('search',['type'=>$type,'destination'=>'Japan','departure'=>now()->addMonth()->toDateString(),'travellers'=>2]);
@endphp
<link rel="author" href="/credits.txt">
<script src="/geo.js"></script>
<div class="stage v{{ $scene }} {{ request()->routeIs('world','home','home.globe')?'asia-view':'' }} {{ request()->routeIs('home','home.globe')?'home-world':'' }}" data-width="{{ $width }}" style="width:{{ $width }}px;min-height:{{ $height }}px">
@include($scene===1?'journey.world':'journey.japan')
</div>
