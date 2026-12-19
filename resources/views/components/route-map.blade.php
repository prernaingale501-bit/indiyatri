@props(['region'])
<svg class="art route-map" role="img" aria-label="{{ $region }} · schematic map" viewBox="0 0 300 300" preserveAspectRatio="none">
@if($region==='Bali')
<defs><linearGradient id="ocean" x2="0" y2="1"><stop stop-color="#a8e3fa"/><stop offset="1" stop-color="#48ade0"/></linearGradient><pattern id="roads" width="32" height="28" patternUnits="userSpaceOnUse" patternTransform="rotate(24)"><path d="M0 8H32M20 0V28M0 22H20" stroke="#fff" opacity=".62" stroke-width=".9" fill="none"/></pattern><path id="island" d="M-5 -5H310V118L270 130 237 146 217 163 188 164 165 199 145 189 135 211 175 226 182 252 121 272 87 260 91 233 112 217 114 181 102 155 75 127 39 114 -5 85Z"/></defs><rect width="300" height="300" fill="url(#ocean)"/><use href="#island" fill="#dce9ca" stroke="#fff" stroke-width="3"/><path d="M0 0H300V103L257 117 204 95 179 114 134 91 89 91 48 72 0 80Z" fill="#a5d298"/><use href="#island" fill="url(#roads)"/><g stroke="white" stroke-width="2.1" fill="none"><path d="M0 67 Q84 68 120 185L126 236 168 247M204 0L179 90 148 130 120 185M300 103L212 135 148 130 88 112M112 0L101 82 148 130M255 0L215 75 237 140"/></g><g fill="#123550" stroke="white" paint-order="stroke" stroke-width="2" font-weight="bold" font-size="10"><text x="30" y="32" font-size="19" font-style="italic">Bali</text><text x="163" y="73">Ubud</text><text x="44" y="111">Canggu</text><text x="79" y="147">Seminyak</text><text x="128" y="172">Legian</text><text x="102" y="210">Kuta</text><text x="119" y="241">Nusa Dua</text></g>
@else
<rect width="300" height="300" fill="#b4dcdf"/>
<path fill="#e5ebd2" d="M0 0H300V127Q227 185 263 240L203 291L116 253L101 178L0 134Z"/>
<path fill="#b9d7aa" d="M0 0H280L198 101L115 87L93 152L0 102Z M121 159L199 123L242 195L209 246L180 213Z"/>
@foreach(range(0,8) as $j)
<path d="M0 {{ $j*19 }} Q{{ 200-$j*12 }} 113 235 {{ 228+$j*5 }}" stroke="white" stroke-width="2" fill="none"/>
@endforeach
@if($region==='Switzerland')<path d="M209 38 L147 102 L83 162 L153 244" fill="none" stroke="#e98332" stroke-width="5" stroke-dasharray="7 3"/>@endif
@foreach(($region==='Bali'?['Ubud'=>[118,88],'Kuta'=>[119,195],'Nusa Dua'=>[177,258]]:['Zurich'=>[209,38],'Lucerne'=>[147,102],'Interlaken'=>[83,162],'Zermatt'=>[153,244]]) as $city=>[$x,$y])
<circle cx="{{ $x }}" cy="{{ $y }}" r="6" fill="#156364" stroke="white" stroke-width="2"/><text x="{{ $x+10 }}" y="{{ $y+4 }}" fill="#123e45" font-size="12">{{ $city }}</text>
@endforeach
@endif</svg>
