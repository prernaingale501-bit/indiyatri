@props(['photo'=>'earth-space-hero.png','title','tag'=>'IndYatra','desc'=>''])
@php($photoPath=str_ends_with($photo,'.png')||str_ends_with($photo,'.jpg')?'/images/travel/'.$photo:'/images/travel/'.$photo.'.jpg')
<section data-scenery="{{ $photo }}" {{ $attributes->class('vpano') }} style="--bg:url('{{ $photoPath }}')"><div class="vwrap vrow">
<div class="vcopy"><small>{{ $tag }}</small>{{ $identity??'' }}<h1>{{ $title }}</h1><p>{{ $desc }}</p>{{ $actions??'' }}</div>{{ $slot }}</div></section>
