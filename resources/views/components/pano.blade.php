@props(['photo'=>'atlas','title','tag'=>'IndiYatra','desc'=>''])
<section data-scenery="{{ $photo }}" {{ $attributes->class('vpano') }} style="--bg:url('/images/travel/{{ $photo }}.jpg')"><div class="vwrap vrow">
<div class="vcopy"><small>{{ $tag }}</small>{{ $identity??'' }}<h1>{{ $title }}</h1><p>{{ $desc }}</p>{{ $actions??'' }}</div>{{ $slot }}</div></section>
