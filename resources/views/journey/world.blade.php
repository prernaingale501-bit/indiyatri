<section class="sky">
<div class="sky-copy {{ request()->routeIs('home.globe')?'home-sky-copy':'' }}">
@if(request()->routeIs('home.globe'))
<small>EXPLORE THE WORLD WITH INDIYATRA</small><h1>Explore<br><em>the World</em></h1>
<p>Plan, book, and experience unforgettable journeys<br>across 195+ countries — all in one place.</p>
<label class="lookup-box"><x-glyph name="Search"/><input type="search" placeholder="Search a country, city or experience..." data-country list="names" aria-label="Search countries"><kbd>⌘ K</kbd></label><datalist id="names"></datalist>
<div class="home-hero-actions"><a href="/countries"><x-glyph name="Compass"/>Explore the World　→</a><button data-film><x-glyph name="Play"/>Watch Stories</button></div>
<div class="home-hero-stats"><span><x-glyph name="Globe"/><b>195+</b><small>Countries</small></span><span><x-glyph name="MapPin"/><b>100K+</b><small>Destinations</small></span><span><x-glyph name="Users"/><b>8.5K+</b><small>Experiences</small></span></div>
<a id="planCountry" href="/planner" hidden>Plan</a>
@else
@if(request()->routeIs('world','home'))
<small>EXPLORE THE WORLD</small><h1>@if(request()->routeIs('home'))Explore<br>the World @else Global World<br>Explorer @endif</h1>
@else
<small>GLOBAL EXPLORER</small><h1>Explore Every<br>Country on Earth</h1>
@endif
<p>An interactive journey across 195+ countries.<br>Discover places, plan trips, and experience<br>the world like never before.</p>
<label class="lookup-box"><x-glyph name="Search"/> <input type="search" placeholder="Search a country, city or experience..." data-country list="names" aria-label="Search countries"><kbd>⌘ K</kbd></label><datalist id="names"></datalist>
@if(request()->routeIs('home'))<a id="planCountry" href="/planner" hidden>Plan</a>@endif
@unless(request()->routeIs('home','home.globe'))<div class="shortcuts">
@foreach(['Explore Countries','Plan Itinerary','Watch Stories','Travel Insights'] as $i=>$label)
@if($i===1)<a id="planCountry" href="/planner">@else<button @if(!$i) data-directory @elseif($i===2) data-film @else data-info="Travel Insights" @endif>@endif
<x-glyph :name="['Globe','MapPin','Video','Users'][$i]"/>{{ $label }}@if($i===1)</a>@else</button>@endif
@endforeach</div>
@endunless
@endif
</div>
<div class="planet"><div class="sphere"><canvas id="earth" width="480" height="480" aria-label="Rotate globe with arrow keys or drag" tabindex="0"></canvas></div><div class="air-route"><i></i></div><div class="halo"></div>
<div class="world-tools"><button data-globe="reset" aria-label="Reset globe"><x-glyph name="Navigation"/></button><button data-globe="1.15">+</button><button data-globe=".87">−</button><button data-spin>3D</button></div><p>◉　Drag to rotate　 •　 Scroll to zoom</p></div>
<section class="spotlight {{ request()->routeIs('home.globe')?'home-spotlight':'' }}">
<div class="postcard"><img alt=""></div>
@if(request()->routeIs('home.globe'))<span class="featured-badge">⭐ Featured Destination</span>@endif
<div class="switch"><button data-globe="prev" aria-label="Previous country">‹</button><button data-globe="next" aria-label="Next country">›</button><button data-heart="India" id="saveCountry" aria-label="Save country">♡</button></div>
<button data-film class="play" aria-label="Watch story">▶</button>
<h2>India</h2><p></p><div class="numbers"><span><x-glyph name="Image"/><b>8,500+</b>Experiences</span><span><x-glyph name="MapPin"/><b>100+</b>Destinations</span><span><x-glyph name="CalendarDays"/><b>Year-round</b>Travel</span></div><a href="/destinations/india">Explore India →</a></section>
</section>
@if(request()->is('world'))<div class="asia-tabs"><a href="/countries">Countries</a><a href="/planner">Itinerary</a><a href="/experiences">Experiences</a><a href="/hotels">Places to Stay</a><a href="/flights">Flights</a><a href="/visa">Visa & Entry</a><a href="/support">Travel Info</a></div>@endif
@unless(request()->routeIs('home','home.globe'))<section class="trending"><button data-directory>View All Countries　→</button><small>POPULAR DESTINATIONS</small><h2>Trending Countries to Explore</h2>
<div class="tiles">
@foreach(['India'=>'Heritage, landscapes & culture','Italy'=>'History, art & world-class cuisine','France'=>'Romance, fashion & iconic landmarks','Switzerland'=>'Alpine beauty & scenic journeys','United States'=>'Iconic cities & diverse landscapes'] as $name=>$desc)
<a class="tile" href="{{ $name==='France'?'/country/france':($destinations->firstWhere('name',$name)?route('destinations.show',$destinations->firstWhere('name',$name)):'/planner?destination='.urlencode($name)) }}" ><img src="/images/travel/{{ ['taj','italy','paris','swiss','america'][$loop->index] }}.jpg" alt=""><b>{{ $name }}</b>{{ $desc }}<i>›</i></a>
@endforeach</div></section>@endunless
@if(request()->is('world'))<div class="asia-banner"><h2>Explore the World in 3D</h2><p>Explore destinations, cultures and iconic landmarks.</p><a class="aqua" href="/explore">Start 3D Explorer →</a></div>@endif
<div hidden><a data-place="France" href="/country/france" data-story="Art, gardens and historic cities from Paris to Provence."></a>@foreach($destinations as $place)<a data-place="{{ $place->name }}" data-story="{{ $place->tagline }}" href="{{ route('destinations.show',$place) }}"><img src="/images/{{ $place->photo }}" alt=""></a>@endforeach</div>
