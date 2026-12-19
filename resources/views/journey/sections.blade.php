@php
$cities=match($scene){
2=>['Tokyo','Kyoto','Osaka','Hokkaido','Okinawa'],
3=>['Tokyo','Kyoto','Osaka','Hiroshima','Hokkaido'],
4=>['Tokyo','Kyoto','Osaka','Hiroshima','Sapporo'],
5=>['Tokyo','Kyoto','Osaka','Hokkaido'],
6=>['Tokyo','Kyoto','Osaka','Hiroshima']};
$activities=match($scene){
2=>['Tea Ceremony','Kimono','Onsen','Sakura'],
3=>['Tea Ceremony','Japanese Cuisine','Hanami','Onsen','Akihabara','Futuristic Tokyo'],
4=>['Tea Ceremony','Cherry Blossom','Japanese Cuisine','Onsen','Anime Culture'],
5=>['Bullet Train','Onsen','Japanese Food Tour','Kimono','Sakura'],
6=>['Cherry Blossom','Onsen','Japanese Cuisine','Bullet Train']};
$photos=['Tokyo'=>'tokyo.webp','Kyoto'=>'kyoto.webp','Osaka'=>'osaka.webp','Hiroshima'=>'gate','Hokkaido'=>'snow','Okinawa'=>'sea','Sapporo'=>'snow','Tea Ceremony'=>'tea','Kimono'=>'kyoto','Onsen'=>'onsen','Sakura'=>'sakura','Hanami'=>'sakura','Japanese Cuisine'=>'sushi','Japanese Food Tour'=>'sushi','Bullet Train'=>'train','Futuristic Tokyo'=>'castle','Akihabara'=>'tokyo','Cherry Blossom'=>'sakura','Anime Culture'=>'tokyo'];
$captions=['Tokyo'=>'The vibrant capital','Kyoto'=>'Temples & tradition','Osaka'=>'Food, fun & nightlife','Hiroshima'=>'History & peace','Hokkaido'=>'Nature, snow & serenity','Okinawa'=>'Coral reefs and island life','Sapporo'=>'Winter landscapes'];
@endphp
<section class="lower" id="intro">
@if($scene===2)
<div class="overview"><article><h2>Discover <em>Japan</em></h2><p>From peaceful temples and cherry blossoms to neon-lit cities and cutting-edge innovation, Japan offers a travel experience like no other.</p>
@foreach(['Rich Heritage'=>'Ancient temples, shrines and timeless traditions','Modern Marvels'=>'Futuristic cities and world-leading technology','Breathtaking Nature'=>'Mount Fuji, hot springs and seasonal beauty','Unique Cuisine'=>'Sushi, ramen, wagyu and more'] as $label=>$text)<div class="feature"><x-glyph :name="['Flower2','Zap','Mountain','Utensils'][$loop->index]"/><div><b>{{ $label }}</b>{{ $text }}</div></div>@endforeach</article>
<button data-film aria-label="Experience Japan" class="film-card"><x-glyph name="CirclePlay"/> Experience Japan</button>
<article class="quick"><h2>Quick Facts</h2>@foreach(['Population'=>'~125.8 Million','Area'=>'377,975 km²','Continent'=>'Asia','Best Time to Visit'=>'Mar – May, Oct – Nov','Visa for Indians'=>'Check requirements'] as $label=>$value)<div class="feature"><x-glyph :name="['Users','Map','Globe','Clock','FileText'][$loop->index]"/><div>{{ $label }}<b>{{ $value }}</b></div></div>@endforeach</article></div>
<a href="{{ $urls[5] }}" class="trip-promo"><div><h2>{{ $scene===4?'Build your Japan itinerary':'Plan Your Japan Journey with AI' }}</h2><p>Personalize your itinerary, daily budget and travel dates.</p><span class="aqua">Create My Japan Trip　→</span></div></a>
@elseif($scene===3)
<div class="more"><small>Experience Japan</small><h2>More Than<br>Just Sightseeing</h2><p>Dive into unique cultural, culinary and futuristic experiences.</p><a class="aqua" href="{{ $urls[4] }}">Explore Experiences　→</a></div>
<div class="bottom"><button data-film class="film-card train"><x-glyph name="CirclePlay"/> Ride the Shinkansen</button><article><h2>Plan Your Japan Trip</h2>@foreach(['Best Time to Visit'=>'Mar – May or Oct – Nov','Currency'=>'Japanese Yen (¥)','Language'=>'Japanese','Visa for Indians'=>'Check visa requirements'] as $label=>$value)<a href="{{ $label==='Visa for Indians'?'/support':$urls[5] }}">{{ $label }}<b>{{ $value }}</b></a>@endforeach</article>
<article class="season-grid"><h2>Seasons in Japan</h2>@include('journey.seasons')</article></div>
@elseif($scene===4)
<div class="heritage"><div><small>CULTURE IN 3D</small><h2>Explore Japan’s<br>Heritage in 3D</h2><p>Interact, rotate and discover the stories behind Japan’s iconic cultural elements.</p>
@foreach(['Samurai Armor','Kimono','Tea Ceremony Set','Origami'] as $i=>$obj)<button data-artifact="{{ $obj }}"><x-glyph :name="['ShieldCheck','Shirt','Coffee','Send'][$i]"/>{{ $obj }}</button>@endforeach</div>
<div class="exhibit" data-relief="Samurai Armor"><canvas tabindex="0" aria-label="Rotate exhibit"></canvas><button data-max>←　Drag to Rotate 360°　→</button></div>
<article><button data-max aria-label="Expand exhibit">⛶</button><h2>Samurai Armor</h2><p>A symbol of honor, discipline and Japan’s rich warrior heritage.</p><div>Period<br>12th – 19th Century<hr>Material<br>Iron, lacquer, silk & leather<hr>Significance<br>Status, protection and identity</div></article></div>
<a href="{{ $urls[5] }}" class="trip-promo"><div><h2>{{ $scene===4?'Build your Japan itinerary':'Plan Your Japan Journey with AI' }}</h2><p>Personalize your itinerary, daily budget and travel dates.</p><span class="aqua">Create My Japan Trip　→</span></div></a>
<div class="essentials"><h2>Plan Better with Essential Info</h2>@foreach(['Visa & Entry','Currency','Language','Getting Around','Travel Tips'] as $i=>$name)<button data-info="{{ $name }}" aria-label="{{ $name }}" ><x-glyph :name="['FileText','Coins','Languages','TrainFront','Info'][$i]"/>{{ $name }}　›</button>@endforeach</div>
@elseif($scene===5)
<aside id="days"><h2>Suggested 7-Day Itinerary</h2>@foreach(['Arrive in Tokyo'=>'Airport transfer, check-in, explore Shibuya','Tokyo City Tour'=>'Tokyo Tower, Asakusa, Akihabara','Mt. Fuji & Lake Kawaguchi'=>'Scenic views, pagoda, lake cruise','Kyoto – Temples & Culture'=>'Fushimi Inari, Kiyomizu-dera, Gion','Osaka – Food & Fun'=>'Osaka Castle, Dotonbori, street food'] as $label=>$detail)
<button data-info="{{ $label }}"><x-art :photo="['tokyo','tokyo.webp','fuji','gate','osaka.webp'][$loop->index]" ratio="4/3"/><span>Day {{ $loop->iteration }}<b>{{ $label }}</b>{{ $detail }}</span></button>@endforeach<a href="#builder" data-days-full>View Full Itinerary　→</a></aside>
<aside id="costs"><button data-info="Seasons" class="best-season"><h2>Best Time to Visit</h2><p>Mar – May · Cherry blossom</p><p>Sep – Nov · Autumn colors</p></button><article><h2>Travel Essentials</h2>@foreach(['Visa'=>'Check before travel','Currency'=>'Japanese Yen (JPY)','Language'=>'Japanese','Time Zone'=>'GMT+9 (Japan Standard Time)','Avg. Daily Budget'=>'₹12,000 – ₹18,000 per person'] as $label=>$value)<button data-info="{{ $label }}"><x-glyph :name="['FileText','Coins','Languages','Clock','CalendarDays'][$loop->index]"/><span><b>{{ $label }}</b>{{ $value }}</span></button>@endforeach</article></aside>
@else
<article class="story"><small>THE STORY</small><h2>The Land of<br>Rising Sun</h2><p>From serene temples and cherry blossoms to neon-lit cities and cutting-edge innovation, Japan offers a travel experience like no other.</p><a href="{{ $urls[4] }}">Read Full Story　→</a></article>
<button class="movie film-card" data-film aria-label="Watch Japan story"><x-glyph name="CirclePlay"/></button>
<div class="temple"><div><button data-model="Pagoda">360°</button><button data-model="Japan">◇</button><button data-film>⚯</button><button data-model="Pagoda">⛶</button></div><div data-relief="Pagoda"><canvas tabindex="0" aria-label="Rotate pagoda"></canvas></div></div>
<div class="seasons"><h2>Best Time to Visit</h2>@include('journey.seasons')</div>
<a href="{{ $urls[5] }}" class="trip-promo"><div><h2>{{ $scene===4?'Build your Japan itinerary':'Plan Your Japan Journey with AI' }}</h2><p>Personalize your itinerary, daily budget and travel dates.</p><span class="aqua">Create My Japan Trip　→</span></div></a>
@endif
<section id="cities"><h2>{{ [2=>'Top Destinations',3=>'Icons of Japan',4=>'Top Cities to Explore',5=>'Top Destinations in Japan',6=>'Top Cities to Explore'][$scene] }}</h2>
@if(in_array($scene,[2,3,5]))<button class="all-link" data-collection="cities">Explore All Destinations　→</button>@endif
<div class="railway">@foreach($cities as $name)<button data-info="{{ $name }}"><x-art :photo="$photos[$name]"/><span><b>{{ $name }}</b>@if($scene!==4){{ $captions[$name] }}@endif</span><x-glyph name="ArrowRight"/></button>@endforeach</div>
@if(in_array($scene,[3,4,6]))<button class="prev" data-move="-1">‹</button><button class="next" data-move="1">›</button>@endif</section>
<section id="experiences">@if($scene!==3)<h2>{{ [2=>'Culture & Experiences',4=>'Must-Do Experiences',5=>'Unmissable Experiences',6=>'Must-Try Experiences'][$scene] }}</h2>@endif
@if(in_array($scene,[2,4]))<button class="all-link" data-collection="experiences">View All Experiences　→</button>@endif
<div class="railway">@foreach($activities as $activity)<button data-info="{{ $activity }}">@if($scene===5)<x-glyph :name="['TrainFront','Waves','CookingPot','Shirt','Flower2'][$loop->index]"/>@else<x-art :photo="$photos[$activity]"/>@endif<span>{{ $activity }}</span></button>@endforeach</div></section>
</section>
