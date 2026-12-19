<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Discover, plan and book thoughtfully designed journeys with IndYatra.">
    <meta name="theme-color" content="#102c41">
    <title>@yield('title', 'IndYatra — Journeys without limits')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="@yield('skin')">
<a class="skip-link" href="#main">Skip to content</a>
@php
    $services = ['flight'=>'Flights','hotel'=>'Hotels','train'=>'Trains','bus'=>'Buses','experience'=>'Experiences','package'=>'Holidays','visa'=>'Visa'];
    $brand = 'IndYatra';
@endphp
<header class="mast" data-nav>
<div class="rail">
<a class="identity" href="/" aria-label="IndYatra home"><svg viewBox="0 0 48 25" width="45" fill="none" stroke="#ff7a00" stroke-width="2.3"><path d="M2 21 16 9l10 9-24 3ZM21 12 30 2l15 16-11-3-5-5"/></svg>IndYatra</a>
<nav class="nav-links">
<a href="/explore">Explore ﹀</a>
<div class="dropdown"><button class="dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">Book</button><div class="dropdown-menu">@foreach($services as $key=>$label)<a class="dropdown-item" href="/?type={{ $key }}#book">{{ $label }}</a>@endforeach</div></div>
<a href="/planner">AI Trip Planner ✨</a><a href="/offers">Offers 🎟️</a><a href="/my-trips">My Trips</a>
</nav>
<div class="tools"><a href="/#book" aria-label="Search"><x-glyph name="Search"/></a><button data-favorites aria-label="Saved destinations"><x-glyph name="Heart"/></button>
@auth
<form method="post" action="/logout">@csrf<button title="Sign out">{{ auth()->user()->name }} ↗</button></form>
@else
<a href="/login" aria-label="Sign in"><x-glyph name="UserRound"/> ﹀</a>
@endauth
<button class="menu-button" data-menu aria-expanded="false" aria-label="Open menu">☰</button></div>
</div></header>
@if(session('status'))<div class="flash">{{ session('status') }}</div>@endif
<main id="main">@yield('content')</main>
<footer class="foot"><div class="rail">
<div><a class="identity" href="/">⛰ IndYatra</a>Your all-in-one travel platform for flights, hotels, trains, experiences, visa and AI-powered trip planning.<br>◎　▶　f　in</div>
<div><b>Explore</b><a href="/explore">Destinations</a><a href="/?type=experience#book">Experiences</a><a href="/?type=package#book">Holidays</a><a href="/destinations/japan">Travel Guides</a></div>
<div><b>Book</b>@foreach(array_slice($services,0,4) as $key=>$label)<a href="/?type={{ $key }}#book">{{ $label }}</a>@endforeach</div>
<div><b>Plan</b><a href="/planner">AI Trip Planner</a><a href="/explore">3D World Explorer</a><a href="/?type=hotel#book">Virtual Tours</a><a href="/my-trips">Itineraries</a></div>
<div><b>Support</b><a href="/support">Help Centre</a><a href="/my-trips">Manage Booking</a><a href="/my-trips">Cancellation & Refunds</a><a href="/support">Contact Us</a></div>
<div><b>Get Travel Inspiration</b>Tips, deals and destination ideas for your next trip.<a class="inspire" href="/offers">Explore offers　→</a></div>
<small>© {{ date('Y') }} IndYatra. All rights reserved. <a href="/support">Help & Support</a></small>
</div></footer>
<dialog id="viewer"><form method="dialog"><button aria-label="Close">×</button></form><div id="viewContent"></div></dialog>
</body></html>
