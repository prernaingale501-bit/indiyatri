@extends('layouts.voy')
@section('hero')
<x-pano title="Tokyo" photo="tokyoblue" tag="Countries　›　Japan　›　Tokyo" desc="A dynamic city where traditional culture meets futuristic skylines, vibrant shopping and world-class cuisine."><x-slot:actions><div class="vrow"><a class="vbtn" href="#cityplan">Plan Tokyo Trip →</a><button class="vbtn ghost" data-preview="japan">▶ Watch City Guide</button></div></x-slot:actions></x-pano>
@endsection
@section('content')
<div class="vtabs"><a href="/country/japan">Japan</a><a href="#cityplan">Overview</a><a href="#things">Things to Do</a><a href="#districts">Neighborhoods</a><a href="#stays">Stays</a><a href="#trips">Day Trips</a><button data-heart="Tokyo">♡</button><button data-share>Share</button></div>
<div class="vsplit tokyo-overview" id="cityplan"><button type="button" class="vbanner tokyo-feature-preview" style="--bg:url(/images/tokyo.webp)" data-preview="japan" aria-label="Play Tokyo city guide"><span class="tokyo-feature-copy"><x-glyph name="CirclePlay"/><small>City Guide</small><strong>Discover Tokyo</strong><span>See the city’s iconic sights and neighborhoods.</span></span></button><div class="vbox vstack tokyo-facts"><h2>Tokyo at a Glance</h2>@foreach(['Country'=>'Japan','Best Time to Visit'=>'Mar – May, Oct – Nov','Nearest Airport'=>'Haneda / Narita','Currency'=>'Japanese yen','Language'=>'Japanese'] as $key=>$val)<div><b>{{ $key }}</b><br>{{ $val }}</div>@endforeach</div>@include('voy.plan',['place'=>'Tokyo'])</div>
<div id="things"><x-deck title="Things to Do in Tokyo" href="/experiences" :cards="[['Tokyo Tower','tokyo.webp'],['Shibuya Crossing','shibuya'],['Senso-ji','senso'],['Tokyo at Night','tokyoblue'],['Taste Tokyo Cuisine','sushi','/experiences']]"/></div>
<div id="districts"><x-deck title="Explore Tokyo’s Neighborhoods" :cards="[['Shibuya','shibuya'],['Asakusa','senso'],['Shinjuku','tokyoblue'],['Ginza','tokyo'],['Akihabara','shibuya']]"/></div>
<div id="stays"><x-deck title="Stays in Tokyo" :cards="[['Park Hotel Tokyo','tokyoroom','/search?type=hotel&destination=Tokyo'],['Shinjuku','sleep','/search?type=hotel&destination=Tokyo'],['Asakusa View','tatami','/search?type=hotel&destination=Tokyo']]"/></div>
<div id="trips"><x-deck title="Popular Day Trips from Tokyo" :cards="[['Mount Fuji & Hakone','fuji'],['Nikko','kinkaku'],['Kamakura','gate']]"/></div>
@endsection
