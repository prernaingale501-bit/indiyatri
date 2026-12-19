@php
$tabs=match($scene){
2=>['Overview'=>'#intro','Top Destinations'=>'#cities','Experiences'=>'#experiences','Culture & Food'=>$urls[4],'Travel Guide'=>$urls[6],'Packages'=>$search('package'),'More ﹀'=>$urls[3]],
5=>['Overview'=>$urls[2],'Itinerary'=>'#days','Top Destinations'=>'#cities','Experiences'=>'#experiences','Places to Stay'=>$search('hotel'),'Travel Info'=>$urls[6],'Visa & Entry'=>'/support','Costs'=>'#costs','FAQs'=>'/support'],
default=>['Overview'=>$urls[2],'Flights'=>$search('flight'),'Hotels'=>$search('hotel'),'Packages'=>$search('package'),'Experiences'=>$urls[4],'Visa'=>'/support','Transfers'=>$search('transfer'),'Travel Guide'=>$urls[3]]};
$markers=match($scene){
2=>['Hokkaido'=>[865,94],'Kyoto'=>[656,179],'Tokyo'=>[917,240],'Osaka'=>[672,343],'Okinawa'=>[631,414]],
3=>['Mount Fuji'=>[592,128],'Kyoto'=>[511,225],'Tokyo'=>[962,257],'Osaka'=>[692,395]],
5=>['Hokkaido'=>[939,96],'Kyoto'=>[552,268],'Tokyo'=>[948,224],'Osaka'=>[604,411],'Mount Fuji'=>[889,357]],
6=>['Mount Fuji'=>[765,133],'Tokyo'=>[1016,241],'Kyoto'=>[700,319]],
default=>[]};
@endphp
<section class="vista">
<div class="scenery"></div><div class="bloom"></div>
@if($scene!==4)<a class="crumb" href="/explore">⌂　 Explore　 ›　 Countries　 ›　 Japan</a>@endif
<div class="headline">
@if($scene===2)<strong>🇯🇵　Japan ●</strong><h1>Japan</h1><h2>Where Tradition Meets Tomorrow</h2><p>A captivating blend of ancient culture, futuristic cities,<br>serene nature, and world-class experiences.</p>
@elseif($scene===3)<strong>🇯🇵　Discover</strong><h1>Japan</h1><p>A harmonious blend of ancient traditions<br>and futuristic wonders.</p><div class="metrics"><span>♜　2,000+<br>Attractions</span><span>☼　4 Seasons<br>Year-round travel</span><span>✈　~7h<br>From India</span></div>
@elseif($scene===4)<small>DISCOVER</small><h1>Japan <sup>🇯🇵</sup></h1><p>Where ancient traditions meet<br>a futuristic tomorrow.</p>
@elseif($scene===5)<strong>🇯🇵　Japan</strong><h1>Land of<br>Tradition & Tomorrow</h1><p>Ancient temples, futuristic cities, serene nature<br>and a culture like no other.</p>
@else<small>DISCOVER</small><h1>Japan</h1><p>A timeless blend of ancient tradition<br>and futuristic innovation.</p>@endif
@if($scene!==3)
<div class="traits">
@foreach(match($scene){2=>['Nature','Culture','Technology','Food','Adventure'],4=>['Culture','Nature','Food','Innovation'],5=>['Temples','Nature','Cities','Food','Shopping'],6=>['Rich Culture','Scenic Landscapes','World-Class Cuisine','Cutting-Edge Technology']} as $i=>$item)
<button data-info="{{ $item }}"><x-glyph :name="(match($scene){2=>['Mountain','Landmark','Cpu','Soup','Trees'],4=>['Landmark','Mountain','Utensils','Sparkles'],5=>['Landmark','Mountain','Building2','Utensils','ShoppingBag'],6=>['Landmark','Mountain','Utensils','Cpu']})[$i]"/>{{ $item }}</button>
@endforeach</div>@endif
<div class="go"><a href="{{ in_array($scene,[2,5])?'#builder':$planner }}">{{ [2=>'Plan Your Trip',3=>'Plan My Trip',4=>'Plan Your Japan Trip',5=>'Plan Your Trip',6=>'Plan Your Trip'][$scene] }}　→</a><button data-film>▷　 Watch {{ in_array($scene,[3,6])?'Story':'Experience' }}</button></div>
</div>
@if($markers)
<div class="relief"><div class="viewport" data-relief="{{ $scene===3?'Island':'Japan' }}">
<canvas tabindex="0" aria-label="Japan landscape. Drag to rotate, scroll to zoom."></canvas></div>
<div class="map-orbit" aria-hidden="true"><i></i></div>
<div class="pins">
@foreach($markers as $name=>$box)
<button data-info="{{ $name }}" style="left:{{ $box[0] }}px;top:{{ $box[1] }}px">
@if($scene===5)<x-art :photo="['Hokkaido'=>'snow','Tokyo'=>'tokyo.webp','Kyoto'=>'kyoto.webp','Mount Fuji'=>'fuji','Osaka'=>'osaka.webp'][$name]"/>@else<x-glyph name="MapPin"/>@endif<span>{{ $name }}@if(in_array($scene,[3,5]))<small>{{ ['Hokkaido'=>'Nature & snow','Mount Fuji'=>'Iconic landmark','Osaka'=>'Food & entertainment','Tokyo'=>'Modern marvels','Kyoto'=>'Temples & culture'][$name] }}</small>@endif</span>
</button>
@endforeach</div></div>
@endif
@if($scene===2)
<div class="tower"><button data-model="Japan">◇<br>3D</button><button data-collection="cities" aria-label="Browse cities">⌖</button><a href="{{ $urls[3] }}">❖</a><button data-zoom="1.15">+</button><button data-zoom=".87">−</button></div>
<a class="mini-world" href="{{ $urls[6] }}" aria-label="Explore Japan in 3D"><span></span><b>◇　Explore Japan in 3D　⛶</b></a>
<div class="metrics facts"><span>Capital<br>Tokyo</span><span>Currency<br>Japanese Yen (¥)</span><span>Language<br>Japanese</span><span>Time Zone<br>GMT +9</span></div>
@elseif($scene===3)
<div class="tower"><button data-model="Island">◇<br>3D</button><a href="{{ $urls[2] }}">◫</a><a href="{{ $urls[4] }}">⚯</a></div>
<div class="booklinks">@foreach(['Flights','Hotels','Tours','Experiences','Packages'] as $i=>$name)<a href="{{ $search(['flight','hotel','package','experience','package'][$i]) }}"><x-glyph :name="['Plane','BedDouble','MapPin','Ticket','Gift'][$i]"/>{{ $name }}</a>@endforeach</div>
<button class="turn" data-model="Island">‹　　 Drag to explore 360°　　 ›</button>
@elseif($scene===4)
<div class="tower"><span id="slideNo">01</span>/04<button data-scene="-1">↑</button><button data-scene="1">↓</button></div>
<div class="metrics facts"><span>▢　 Best Time to Visit<br>Mar – May, Sep – Nov</span><span>₹　 Avg. Trip Cost<br>₹1.2L – ₹2.5L per person</span><span>✈　 Flight Time (India)<br>~ 7h 30m</span><a href="/support">Visa<br>Check entry requirements</a></div>
@elseif($scene===5)
<div class="tower"><button data-zoom="1">➤</button><button data-zoom="1.15">+</button><button data-zoom=".87">−</button><button data-model="Japan">◇ 3D</button></div>
@else
<aside class="nation"><b>◎　Explore Countries</b>@foreach(['Japan','France','Italy','United States','United Kingdom','United Arab Emirates','Thailand','Singapore'] as $i=>$n)<a href="{{ $i?'/explore?country='.urlencode($n):$urls[2] }}">{{ ['🇯🇵','🇫🇷','🇮🇹','🇺🇸','🇬🇧','🇦🇪','🇹🇭','🇸🇬'][$i] }}　{{ $n }}</a>@endforeach<a href="/explore#countries">View All Countries　→</a></aside>
<aside class="nation details"><b>🇯🇵　Japan</b>@foreach(['Capital'=>'Tokyo','Language'=>'Japanese','Currency'=>'Japanese Yen (¥)','Time Zone'=>'GMT +9','Seasons'=>'Spring · Summer · Fall · Winter'] as $label=>$value)<p>{{ $label }}<br><strong>{{ $value }}</strong></p>@endforeach</aside>
<button class="turn" data-model="Japan">⟳　Drag to Explore Japan in 3D</button>
@endif
@if(in_array($scene,[2,5]))
<form id="builder" method="post" action="/planner">@csrf<h2>Plan Your Japan Trip</h2>
<input type="hidden" name="destination" value="Japan"><input type="hidden" name="pace" value="balanced"><input type="hidden" name="budget" value="150000"><input type="hidden" name="prompt">
<div>@foreach(['Itinerary','Flights','Hotels','Packages'] as $i=>$kind)<button type="button" data-kind="{{ ['plan','flight','hotel','package'][$i] }}">{{ $kind }}</button>@endforeach</div>
<label><x-glyph name="CalendarDays"/> Duration<select name="days">@foreach([7,3,5,10,14] as $d)<option value="{{ $d }}" @selected($d===7)>{{ $d }} Days</option>@endforeach</select></label>
<label><x-glyph name="Users"/> Travelers<select name="travellers">@foreach(range(1,9) as $d)<option value="{{ $d }}" @selected($d===2)>{{ $d }} {{ Str::plural('Adult',$d) }}</option>@endforeach</select></label>
<label><x-glyph name="CalendarDays"/> Travel Date<input name="departure" type="date" required min="{{ today()->toDateString() }}" value="{{ today()->addMonth()->toDateString() }}"></label>
<button class="aqua">Create Itinerary　✦</button><a href="{{ $planner }}">Or customize manually　→</a></form>
@endif
</section>
@if(in_array($scene,[2,5,6]))
<nav class="subnav">@foreach($tabs as $name=>$link)<a href="{{ $link }}">@if($scene===6)<x-glyph :name="['Mountain','Plane','BedDouble','ShoppingBag','Binoculars','FileText','Car','BookOpen'][$loop->index]"/>@endif{{ $name }}</a>@endforeach
@if($scene!==6)<button data-heart="Japan" aria-label="Save Japan">♡</button><button data-share>↗ Share</button>@endif</nav>
@endif
@include('journey.sections')
