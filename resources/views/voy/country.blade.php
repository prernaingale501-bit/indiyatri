@extends('layouts.voy')
@php
$key=$country??request()->route('country')??Str::slug(request('destination','india'));
$place=ucfirst($key);
[$photo,$desc,$places,$pics,$money,$lang,$acts]=match($key){
'japan'=>['fujilake','A captivating blend of ancient traditions, serene temples, vibrant cities and breathtaking natural beauty.',['Tokyo','Kyoto','Osaka','Hokkaido'],['tokyo.webp','kyoto.webp','travel/dotonbori.jpg','travel/lavender.jpg'],'Japanese yen','Japanese',['Temple Visits','Sakura','Onsen','Japanese Cuisine','Mount Fuji','Bullet Train']],
'india'=>['taj','A diverse land of timeless heritage, majestic mountains, vibrant cities and rich cultural experiences.',['Delhi','Agra','Jaipur','Mumbai','Kochi'],['travel/delhi.jpg','travel/taj.jpg','travel/jaipur.jpg','travel/mumbai.jpg','travel/kochi.jpg'],'Indian rupee','Hindi, English and regional languages',['Heritage Tours','Himalayan Adventures','Indian Cuisine','Wellness & Yoga','Backwater Cruises','Desert Trails']],
'france'=>['paris','A land of timeless art, iconic landmarks, charming regions and world-class cuisine, from Paris to Provence.',['Paris','Provence','Loire Valley','French Riviera','French Alps'],['travel/paris.jpg','travel/provence.jpg','travel/loire.jpg','travel/riviera.jpg','travel/frenchalps.jpg'],'Euro','French',['Iconic Landmarks','Wine Tastings','French Cuisine','Countryside Tours','Alpine Adventures','Riviera Escapes']],
'indonesia'=>['bali','A tropical archipelago of stunning islands, ancient temples, vibrant culture and extraordinary natural wonders.',['Bali','Jakarta','Yogyakarta','Lombok','Komodo'],['travel/bali.jpg','travel/jakarta.jpg','travel/yogyakarta.jpg','travel/lombok.jpg','travel/komodo.jpg'],'Indonesian rupiah','Indonesian',['Temple Visits','Volcano Trek','Island Hopping','Diving','Local Cuisine','Beach Walks']],
default=>['swiss','A breathtaking alpine nation of snowy peaks, crystal-clear lakes, scenic trains and charming cities.',['Zurich','Lucerne','Interlaken','Zermatt'],['travel/zurich.jpg','travel/lucerne.jpg','travel/interlaken.jpg','travel/zermatt.jpg'],'Swiss franc','German, French, Italian and Romansh',['Scenic Train Rides','Jungfraujoch','Cable Car','Lake Cruises','Swiss Cuisine','Snow Activities']]};
$captions=match($key){
'india'=>['History and heritage','Iconic landmarks','Palaces and royalty','Coastal city life','Backwaters and culture'],
'japan'=>['Modern city and iconic sights','Historic temples and shrines','Nightlife and street food','Nature and scenic landscapes'],
'france'=>['Art and architecture','Lavender fields and villages','Châteaux and gardens','Beaches and coastal towns','Mountains and lakes'],
'indonesia'=>['Temples and beaches','City life and history','Art and Javanese culture','Beaches and mountains','Home of the Komodo dragon'],
default=>['Lakeside culture','Old town and lake views','Alpine adventures','Matterhorn views']};
$cards=collect($places)->map(fn($p,$i)=>[$p,$pics[$i],$p==='Tokyo'?'/tokyo':($p==='Bali'?'/search?type=hotel':'/planner?destination='.urlencode($p)),$captions[$i]]);
if($key!=='japan'){
$days=['Arrive in '.$places[0],$places[0].' city tour',$places[1],$places[2],$places[3],end($places).' highlights','Departure'];
$images=[$pics[0],$pics[0],$pics[1],$pics[2],$pics[3],end($pics),$pics[0]];
$notes=['Hotel check-in and local walk',$acts[0],$acts[1],$acts[2],$acts[3],$acts[4],'Return transfer'];
if($key==='india'){
 $days=['Arrive in Delhi','Delhi to Agra','Agra to Jaipur','Jaipur Sightseeing','Jaipur to Mumbai','Mumbai City Tour','Departure from Mumbai'];
 $images=[$pics[0],$pics[1],$pics[2],'travel/india.jpg',$pics[3],$pics[3],$pics[3]];
 $notes=['Airport transfer and Old Delhi','Taj Mahal and Agra Fort','City Palace','Amber Fort and Hawa Mahal','Evening walk on Marine Drive','Gateway of India and Colaba','Shopping and airport transfer'];
}elseif($key==='france'){
 $days=['Arrive in Paris','Paris Sightseeing','Paris to Loire Valley','Loire to Provence','Provence Experience','Provence to French Riviera','Nice & Departure'];
 $images=[$pics[0],$pics[0],$pics[2],$pics[1],'travel/lavender-fields.jpg',$pics[3],$pics[3]];
 $notes=['Eiffel Tower and Seine','Louvre and Notre-Dame','Châteaux and gardens','Village walk and markets','Lavender fields and local food','Old town and coast','Promenade and airport transfer'];
}elseif($key==='switzerland'){
 $days=['Arrive in Zurich','Zurich to Lucerne','Interlaken Exploration','Jungfrau Region','Interlaken to Zermatt','Zermatt Experience','Depart from Zurich'];
 $images=[$pics[0],$pics[1],$pics[2],'travel/snow.jpg','travel/swissrail.jpg',$pics[3],$pics[0]];
 $notes=['Old town and lake walk','Scenic train ride','Lakes and alpine trails','Jungfraujoch excursion','Mountain rail journey','Cable car and village walk','Return transfer'];
}
}
@endphp
@section('title',request()->routeIs('planner.create')?$place.' Trip Planner':($key==='india'?'Incredible India':'Experience '.$place))
@section('hero')
<script src="/geo.js"></script>
<x-pano :data-country="$key" :photo="match($key){'india'=>'ladakh','france'=>'lavender-fields','switzerland'=>'matterhorn',default=>$photo}" :title="($key==='india'||$key==='indonesia'?'Incredible ':($key==='switzerland'?'':'Experience ')).$place" :desc="$desc" :tag="'Countries　›　'.$place" class="vcountry">
<x-slot:identity><div class="nation"><span aria-hidden="true"></span>{{ $place }}</div></x-slot:identity>
<x-slot:actions>
@php($interests=match($key){
'india'=>['Landmark'=>'Heritage','Mountain'=>'Nature','Flower2'=>'Culture','Utensils'=>'Food','Binoculars'=>'Adventure'],
'indonesia'=>['Landmark'=>'Culture','Mountain'=>'Nature','Palmtree'=>'Beaches','Waves'=>'Diving','Compass'=>'Adventure'],
'france'=>['Landmark'=>'Heritage','Flower2'=>'Culture','Trees'=>'Nature','Utensils'=>'Food','Palmtree'=>'Beaches'],
'japan'=>['Landmark'=>'Culture','Mountain'=>'Nature','Flower2'=>'Sakura','Utensils'=>'Food','Soup'=>'Onsen'],
default=>['Mountain'=>'Mountains','Waves'=>'Lakes','TrainFront'=>'Trains','Building2'=>'Cities','Snowflake'=>'Snow']})
<div class="vrow nation-icons">@foreach($interests as $symbol=>$label)<span><x-glyph :name="$symbol"/>{{ $label }}</span>@endforeach</div><br><div class="vrow"><a class="vbtn" href="/planner?destination={{ $place }}">Plan Your Trip →</a><button class="vbtn ghost" data-show="{{ $photo }}">▶ Watch Experience</button></div></x-slot:actions>
<div class="vscene"><div><canvas tabindex="0" data-model="{{ $place }}" aria-label="Rotate {{ $place }}"></canvas></div>
@php($layout=match($key){'india'=>[[19,17],[65,35],[9,34],[3,58],[44,81]],'france'=>[[52,11],[15,64],[4,30],[40,78],[52,41]],'indonesia'=>[[33,72],[0,45],[5,68],[52,45],[64,74]],'switzerland'=>[[51,18],[10,32],[48,50],[19,67]],default=>[[58,48],[12,39],[22,72],[56,10]]})
@foreach($cards as $card)<a data-info="{{ $card[0] }}" class="vpin" href="{{ $card[2] }}" style="--x:{{ $layout[$loop->index][0] }}%;--y:{{ $layout[$loop->index][1] }}%">@if(in_array($key,['india','france']))<img src="/images/{{ $card[1] }}" alt="">@endif{{ $card[0] }}</a>@endforeach
<div class="vzoom"><button data-z="1.25" aria-label="Zoom in">+</button><button data-z=".8" aria-label="Zoom out">−</button><button data-z="1" aria-label="Reset view">⌖</button><button data-spinmap aria-label="Rotate automatically">↻</button></div></div>
@include('voy.plan')
</x-pano>
@endsection
@section('content')
<div class="vtabs"><a href="#overview">Overview</a><a href="#days">Itinerary</a><a href="#top">Top Cities</a><a href="#activities">Experiences</a><a href="/search?type=hotel&destination={{ ['Japan'=>'Tokyo','Indonesia'=>'Bali','Switzerland'=>'Lucerne'][$place]??$place }}">Places to Stay</a><a href="#info">Travel Info</a><a href="/visa?destination={{ $place }}">Visa & Entry</a><a href="#cost">Costs</a><button data-heart="{{ $place }}" aria-label="Save">♡</button><button data-share>Share</button></div>
@if($key==='indonesia')
<section id="overview" class="vsplit" style="--cols:1.2fr 1.6fr 1fr">
<div><h2>Discover Indonesia</h2><p>Explore Bali’s lake temples, the volcanic landscapes of Java and the islands around Komodo.</p>
@foreach(['Flower2'=>'Rich culture','Mountain'=>'Natural wonders','Waves'=>'Island escapes'] as $icon=>$text)<p><x-glyph :name="$icon"/>　<b>{{ $text }}</b></p>@endforeach</div>
<button class="vbanner" style="--bg:url(/images/travel/sea.jpg);margin:0;height:100%" data-preview="bali"><x-glyph name="CirclePlay"/> Experience Indonesia</button>
<aside class="vbox vstack"><h2>Quick Facts</h2><b>Asia</b>Indonesian rupiah<hr>Bahasa Indonesia<a class="vbtn" id="days" href="/planner?destination=Indonesia">Plan 7 days →</a></aside></section>
<section id="top"><x-deck title="Top Destinations in Indonesia" :cards="$cards"/></section>
<div id="activities"><x-deck title="Unmissable Experiences" :cards="collect($acts)->map(fn($act,$idx)=>[$act,['bali','peak','sea','pool','sushi','balipool'][$idx],'/planner?destination=Indonesia&city='.urlencode($act)])"/></div>
@else
<div class="vsplit" id="overview" style="--cols:1fr 2.24fr">
<div class="vbox" id="days"><h3>Suggested 7-Day Itinerary</h3>@include('voy.days')<a href="{{ $key==='japan'?'/holidays/japan':'/planner?destination='.$place }}">View Full Itinerary →</a></div>
<div class="vstack vguide"><div class="vbox" id="top"><x-deck :title="'Top Destinations in '.$place" :cards="$cards"/></div>
<div class="vbox" id="activities"><h2>Unmissable Experiences</h2><div class="vgrid" style="--n:6">@foreach($acts as $act)<a class="vbox vtiles" style="padding:.8em .25em" href="{{ $key==='japan'?'/experiences':'/planner?destination='.urlencode($place.' '.$act) }}"><x-glyph :name="(match($key){'japan'=>['Landmark','Flower2','Coffee','Utensils','Mountain','TrainFront'],'switzerland'=>['TrainFront','Mountain','Navigation','Waves','Utensils','Snowflake'],'france'=>['Landmark','Cherry','CookingPot','Trees','Mountain','Waves'],default=>['Landmark','Mountain','Soup','Flower2','Waves','Sun']})[$loop->index]"/>{{ $act }}</a>@endforeach</div></div>
@if($key==='japan')<a class="vbtn pale" href="/destinations/japan">Explore Japan’s interactive 3D collection →</a>@endif</div></div>
@endif
<div class="vgrid country-info-grid {{ $key==='japan'?'country-info-grid--japan':'' }}" id="info" style="--n:{{ $key==='japan'?2:3 }};margin-top:1em">@if($key!=='japan')<button class="vbanner" data-show="{{ match($key){'india'=>'ladakh','france'=>'provence',default=>$photo} }}" style="--bg:url(/images/travel/{{ match($key){'india'=>'ladakh','france'=>'provence',default=>$photo} }}.jpg);margin:0"><x-glyph name="CirclePlay"/> Experience {{ $place }}</button>@endif
<div class="vbox"><h3>Seasons in {{ $place }}</h3><div class="vgrid" style="--n:2">@foreach(['Spring','Summer','Autumn','Winter'] as $season)<div class="vbox"><x-glyph :name="['Flower2','Sun','Leaf','Snowflake'][$loop->index]"/> {{ $season }}<br><small>{{ ['Mar – May','Jun – Aug','Sep – Nov','Dec – Feb'][$loop->index] }}</small></div>@endforeach</div></div>
<div class="vbox vstack"><h3>Travel Essentials</h3><a href="/visa?destination={{ $place }}"><x-glyph name="FileText"/> Visa & Entry →</a><b><x-glyph name="Coins"/> Currency　{{ $money }}</b><span><x-glyph name="Languages"/> Language　{{ $lang }}</span><a href="/support">Travel Support →</a></div></div>
@if($key==='switzerland')<section class="vbanner" style="--bg:url(/images/travel/swissrail.jpg)"><h2>Explore Switzerland by Train</h2><a class="vbtn" href="/planner?destination=Switzerland">Discover Rail Journeys →</a></section>@endif
<div id="cost">@include('voy.products',['items'=>App\Models\InventoryItem::where('type','package')->whereIn('destination',[$place,['India'=>'Rajasthan','Indonesia'=>'Bali','Switzerland'=>'Zurich'][$place]??$place])->get(),'heading'=>'Curated '.$place.' Tour Packages'])</div>
@endsection
