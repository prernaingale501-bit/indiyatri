<section class="vland" style="--land:url('/images/travel/liberty.jpg')">
<div><small><x-glyph name="Sparkles"/>　3D EXPLORER</small><h2>Explore the World in 3D</h2><p>Interact, rotate and discover iconic landmarks, cultures and experiences.</p>
<div class="vchecks">✓　Destination views<br>✓　Iconic landmarks & stories<br>✓　Plan & save your itinerary</div>
<a class="vbtn" data-visit href="/world?country=United%20States">Start 3D Explorer →</a></div>
<div class="vlandnav"><button data-land-step="-1" aria-label="Previous landmark">‹</button><span>New York</span><button data-land-step="1" aria-label="Next landmark">›</button></div>
<div class="vstack">@foreach([['New York','Statue of Liberty','liberty','United States'],['Paris','Eiffel Tower','paris','France'],['Rome','Colosseum','italy','Italy'],['Sydney','Opera House & Harbour','sydney','Australia']] as [$city,$name,$photo,$country])<button class="vrow" data-land="{{ $photo }}" data-city="{{ $city }}" data-focus="{{ $country }}"><img src="/images/travel/{{ $photo }}.jpg" alt=""><span><b>{{ $city }}</b><br>{{ $name }}</span>›</button>@endforeach</div></section>
