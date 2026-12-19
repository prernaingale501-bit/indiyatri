<div class="vcraft {{ isset($heroJet)?'hero-jet':'' }} {{ isset($compact)?'compact-jet':'' }}" data-price-base="{{ $item->price??0 }}" data-reserved="{{ $context['seat']??'' }}">
<canvas data-plane aria-label="Aircraft model. Drag to orbit, pinch to zoom or choose a seat on the map."></canvas>
<div class="flight-tools">
<button type="button" aria-label="Pause motion" data-pause><x-glyph name="Pause"/><x-glyph name="Play" hidden/></button>
<button type="button" aria-label="Reset camera" data-reset><x-glyph name="RotateCcw"/></button>
<button type="button" aria-label="Full screen" data-full><x-glyph name="Maximize"/><x-glyph name="Minimize" hidden/></button>
</div>
<div class="flight-tools modes">
@foreach(['Exterior','Cabin','Seat','Aisle'] as $i=>$modeName)
<button type="button" data-view="{{ $i }}" @if($i===1) data-cut @endif>{{ $modeName }}</button>
@endforeach
</div>
<div class="jet-tip" hidden><small></small><strong></strong><span></span><b></b></div>
<div class="jet-classes" hidden>@foreach(['Economy','Premium','Business'] as $fare=>$name)<button type="button" data-zone="{{ $fare }}">{{ $name }}</button>@endforeach</div>
<output data-position aria-live="polite">Loading aircraft…</output>
</div>
<small>Drag to rotate · Pinch to zoom {{ isset($compact)&&!isset($subtotal)?'· Preview only':'· Tap a seat in cabin view' }}</small>
