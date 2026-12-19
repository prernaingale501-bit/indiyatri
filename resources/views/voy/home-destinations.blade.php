<section class="home-destinations">
<div class="home-destinations-heading"><h2>Popular Around the World</h2><a href="/countries">View All Destinations　→</a></div>
<div class="home-destination-grid">
@foreach([
 ['India','Heritage, mountains & culture','taj','/country/india'],
 ['Switzerland','The land of Alps','swiss','/country/switzerland'],
 ['Italy','History, art & cuisine','italy','/search?type=package&destination=Italy'],
 ['Bali','Beaches, temples & more','bali','/search?type=package&destination=Bali'],
 ['Dubai','A world of luxury','dubai','/search?type=package&destination=Dubai'],
] as [$name,$tagline,$image,$href])
<a class="home-destination-card" href="{{ $href }}" style="--destination-image:url('/images/travel/{{ $image }}.jpg')"><span><b>{{ $name }}</b><small>{{ $tagline }}</small></span><i>›</i></a>
@endforeach
</div>
</section>
