const BUTTON_SELECTOR='button:not(.dropdown-toggle):not(.dropdown-item),a.vbtn,a.button,a.btn,a[role="button"],.home-hero-actions a,.go a'
const CONTROL_GROUPS='.dropdown-menu,.vtabs,.trip-tabs,.service-tabs,.nav-tabs,.nav-pills,.pagination,.world-tools,.map-buttons,.ground-tools,.jet-stage,.sleeper-scene,.switch,.vlandnav,.vland .vstack,.vzoom,.stay-scenes,.offer-carousel-controls,.hotel-photos,.vroom,.stage,.tower,.jet-classes,.seat-map,.vrows,.flight-tools,.modes'
const CONTROL_BUTTONS='[role="option"],[data-berth],[data-preview-seat],[data-marker],[data-land-step],[data-method],[data-region],[data-letter],[data-zoom],[data-spin],[data-globe],[data-mapzoom],[data-focus-seat]'
const TAB_SELECTOR='.vtabs:not(#week)>a:not([data-letter]),.vtabs:not(#week)>button:not([data-letter]),.service-tabs>a,.service-tabs>button,.trip-tabs>a,.trip-tabs>button,.nav-tabs>.nav-link,.nav-pills>.nav-link,.asia-tabs>a,.subnav>a,button[data-kind]:not([data-code]),[role="tab"]'
const ICONS={
 close:'X',back:'ArrowRight',previous:'ArrowRight',next:'ArrowRight',search:'Search',
 save:'Heart',favorite:'Heart',reset:'RotateCcw',refresh:'RotateCcw',zoom:'Plus',
 pause:'Pause',play:'Play',share:'Send',fullscreen:'Maximize',full:'Maximize',
 home:'House',menu:'Compass',swap:'ArrowRight',book:'ArrowRight',apply:'Ticket',
 continue:'ArrowRight',view:'ArrowRight',explore:'Compass',create:'Sparkles',
 clear:'RotateCcw',filter:'Search',subscribe:'ArrowRight'
}
const glyph=name=>{
 const svg=document.createElementNS('http://www.w3.org/2000/svg','svg')
 svg.classList.add('iy-button-icon')
 svg.setAttribute('aria-hidden','true')
 svg.setAttribute('viewBox','0 0 24 24')
 svg.setAttribute('fill','none')
 svg.setAttribute('stroke','currentColor')
 svg.setAttribute('stroke-width','1.8')
 svg.setAttribute('stroke-linecap','round')
 svg.setAttribute('stroke-linejoin','round')
 const use=document.createElementNS('http://www.w3.org/2000/svg','use')
 use.setAttribute('href',`/travel-icons.svg#${name}`)
 svg.append(use)
 return svg
}

const TAB_ICONS=[
 [/visa|passport|document|entry|compliance/i,'FileText'],[/guide|resource|faq|help|support/i,'BookOpen'],
 [/flight|airline|one way|round trip/i,'Plane'],[/hotel|stay|villa|room|resort|accommodation/i,'Hotel'],
 [/train|rail/i,'TrainFront'],[/bus|coach/i,'Bus'],[/holiday|package|trip|itinerary|day trip/i,'CalendarDays'],
 [/experience|activity|things to do/i,'Sparkles'],[/destination|city|cities|region|neighborhood|country|continent|map/i,'MapPin'],
 [/cost|price|fare|payment|budget/i,'CircleDollarSign'],[/offer|coupon|deal/i,'Ticket'],
 [/amenit/i,'BadgeCheck'],[/transport/i,'Car'],[/passport/i,'BookOpen'],
 [/status|confirmation|check/i,'BadgeCheck'],[/upcoming/i,'CalendarDays'],[/past/i,'Clock'],[/saved|save|favorite/i,'Heart'],[/itinerary|trip/i,'CalendarDays'],
 [/overview|all|world/i,'Globe'],[/share/i,'Send'],
 [/cruise|yacht|ocean/i,'Waves'],[/private aviation/i,'Plane'],[/visa/i,'BookOpen'],[/favorite/i,'Heart'],
 [/list/i,'FileText'],[/customiz/i,'Sparkles']
]

function addTabIcon(tab){
  if(tab.querySelector('svg,.glyph'))return
  const text=(tab.innerText||tab.textContent||'').trim()
  const match=TAB_ICONS.find(([pattern])=>pattern.test(text))
  const icon=glyph(match?.[1]||'Map')
  icon.classList.add('glyph','iy-tab-icon')
  tab.insertBefore(icon,tab.firstChild)
}

function enhanceTabs(root=document){
 if(root.matches?.(TAB_SELECTOR))addTabIcon(root)
 root.querySelectorAll(TAB_SELECTOR).forEach(addTabIcon)
}

function enhance(element){
 if(element.classList.contains('iy-button')||element.matches('.experience-category-tile,.experience-feature-image,.tokyo-feature-preview')||element.matches(CONTROL_BUTTONS)||element.matches(TAB_SELECTOR)||element.closest(CONTROL_GROUPS))return
 element.classList.add('iy-button')
 const iconAlreadyPresent=element.querySelector('svg,.glyph')
 if(iconAlreadyPresent)return
 const visibleText=(element.innerText||'').trim()
 const text=(visibleText||element.getAttribute('aria-label')||element.title||'').trim()
 if(!text)return
 const symbolOnly=/^[+\-−×‹›<>↔⇄♡♥★☆⌖⌕⟳⤢▶▷◀◂▸⚙️☰⧉]+$/u.test(text)
 const hasArrow=/[→↗↘←➜➤]/u.test(text)
 if(symbolOnly){element.classList.add('iy-button--icon');return}
 if(hasArrow)return
 const key=text.toLowerCase().split(/\s+/).find(word=>Object.hasOwn(ICONS,word))
 const icon=ICONS[key]||'ArrowRight'
 const iconElement=glyph(icon)
 if(['back','previous'].includes(key))iconElement.classList.add('iy-button-icon--reverse')
 element.append(iconElement)
 if(!visibleText)element.classList.add('iy-button--icon')
}

function enhanceAll(root=document){
 root.querySelectorAll(BUTTON_SELECTOR).forEach(enhance)
}

enhanceAll()
enhanceTabs()
new MutationObserver(records=>records.forEach(record=>record.addedNodes.forEach(node=>{
 if(node.nodeType!==Node.ELEMENT_NODE)return
 if(node.matches?.(BUTTON_SELECTOR))enhance(node)
 enhanceAll(node)
 enhanceTabs(node)
}))).observe(document.body,{childList:true,subtree:true})
