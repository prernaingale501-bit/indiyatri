@props(['cards','title'=>'','href'=>'','n'=>count($cards)])
@if($title)<h2>{{ $title }} @if($href)<a href="{{ $href }}">View All　→</a>@endif</h2>@endif
<div class="vgrid" style="--n:{{ $n }}">@foreach($cards as $card)
<a class="vphoto" href="{{ $card[2]??'/planner?destination='.urlencode($card[0]) }}"><img loading="lazy" src="/images/{{ str_contains($card[1],'.')?$card[1]:'travel/'.$card[1].'.jpg' }}" alt=""><span><b>{{ $card[0] }}</b>{{ $card[3]??'' }}</span></a>
@endforeach</div>
