@props(['photo','ratio'=>'16/9'])
<img {{ $attributes->class('art') }} style="aspect-ratio:{{ $ratio }};object-fit:cover" src="{{ str_contains($photo,'.')?asset('images/'.$photo):asset('images/travel/'.$photo.'.jpg') }}" alt="">
