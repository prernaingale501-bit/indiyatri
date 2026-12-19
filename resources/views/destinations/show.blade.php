@extends('layouts.voy')
@section('title',$destination->name)
@section('hero')
<section class="vpano" style="--bg:url('{{ asset('images/'.$destination->photo) }}')"><div class="vwrap"><div class="vcopy"><small>{{ $destination->region }}</small><h1>{{ $destination->name }}</h1><p>{{ $destination->tagline }}</p>
<a class="vbtn" href="{{ route('planner.create',['destination'=>$destination->name]) }}">Plan my trip →</a></div></div></section>
@endsection
@section('content')
<div class="vbox vrow"><b>{{ $destination->currency }}</b><b>{{ $destination->best_season }}</b><a class="vbtn" href="{{ route('search',['type'=>'flight','destination'=>$destination->name]) }}">Find flights →</a></div>
<h2>Explore {{ $destination->name }}</h2><p>{{ $destination->description }}</p>
<div class="vgrid">@foreach($destination->highlights as $highlight)<a class="vbox" href="{{ route('planner.create',['destination'=>$destination->name,'city'=>$highlight]) }}">{{ ucfirst($highlight) }} →</a>@endforeach</div>
@foreach(['Stays'=>$stays,'Experiences'=>$experiences,'Packages'=>$packages] as $label=>$items)
@if($items->isNotEmpty())<h2>{{ $label }}</h2><div class="vgrid">@foreach($items as $item)<a class="vbox vstack" href="{{ route('selection',$item) }}"><img class="vpic" src="{{ asset('images/'.$item->photo) }}" alt=""><b>{{ $item->title }}</b>₹{{ number_format($item->price) }} →</a>@endforeach</div>@endif
@endforeach
@endsection
