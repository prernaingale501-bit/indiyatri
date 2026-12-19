@php
$types=['flight'=>['Plane','Flights','Delhi','London'],'hotel'=>['BedDouble','Hotels','','Bali'],'train'=>['TrainFront','Trains','Delhi','Mumbai'],'bus'=>['Bus','Buses','Delhi','Manali'],'package'=>['Palmtree','Holidays','','Greece'],'experience'=>['Sparkles','Experiences','','Bali'],'visa'=>['BookOpen','Visa','','France'],'transfer'=>['Car','Transfers','','Dubai']];
$t=$search['type']??$type??'flight';
[$icon,$caption,$from,$to]=$types[$t];
$date=$search['departure']??now()->addMonth()->toDateString();
@endphp
<form class="vbox vq" action="/search" id="book">
@if(isset($home))<div class="vtabs">@foreach($types as $key=>[$g,$label,$a,$b])<a href="{{ $key==='visa'?'/visa':'/?type='.$key.'#book' }}" @class(['vactive'=>$t===$key])><x-glyph :name="$g"/>{{ $label }}</a>@endforeach</div>
@elseif(!isset($search))<div class="vtabs" style="max-width:32em">@foreach($t==='hotel'?['Hotels','Villas','Resorts']:['Round Trip','One Way','Multi-City'] as $label)<button type="button" data-method="{{ $loop->index }}" @class(['vactive'=>$loop->first])>{{ $label }}</button>@endforeach</div>@endif
@if($t==='hotel'&&in_array(request('stay'),['Villas','Resorts']))<input name="stay" type="hidden" value="{{ request('stay') }}">@endif
<input type="hidden" name="type" value="{{ $t }}">
<div class="vrow">
@if($from)<label><x-glyph :name="$icon"/><span>From<input name="origin" value="{{ $search['origin']??$from }}" required></span></label><button type="button" data-reverse>⇄</button>@endif
<label><x-glyph :name="$icon"/><span>{{ $from?'To':'Destination' }}<input name="destination" value="{{ $search['destination']??$to }}" required></span></label>
<label><x-glyph name="CalendarDays"/><span>{{ $t==='hotel'?'Check-in':'Departure' }}<input type="date" name="departure" required value="{{ $date }}"></span></label>
@if(in_array($t,['hotel','flight','bus']))<label><span>{{ $t==='hotel'?'Check-out':'Return' }}<input type="date" name="return" value="{{ isset($search)?($search['return']??''):($t==='bus'?'':now()->addMonth()->addWeek()->toDateString()) }}"></span></label>@endif
<label class="traveller-field"><x-glyph name="Users"/><span>Travellers<input type="hidden" name="travellers" value="{{ $search['travellers']??2 }}"><span class="dropdown traveller-dropdown"><button class="btn btn-light dropdown-toggle traveller-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" data-traveller-label>{{ $search['travellers']??2 }} Adults</button><span class="dropdown-menu traveller-menu">@foreach(range(1,9) as $n)<button class="dropdown-item d-flex align-items-center justify-content-between @if(($search['travellers']??2)==$n) active @endif" type="button" data-traveller-option="{{ $n }}"><span>{{ $n }} Adult{{ $n>1?'s':'' }}</span><span class="traveller-check" aria-hidden="true">{{ ($search['travellers']??2)==$n?'✓':'' }}</span></button>@endforeach</span></span></span></label>
<button class="vbtn"><x-glyph name="Search"/>Search {{ $caption }}</button></div></form>
