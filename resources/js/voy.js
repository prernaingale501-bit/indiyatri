import {addDaysToISO,daysBetweenISO,setDateInput,setDateMinimum} from './date-controls.js'
const q=s=>document.querySelector(s),all=s=>[...document.querySelectorAll(s)]
// Apply the same Indian grouping to server-rendered prices and interactive estimates.
const priceNodes=document.createTreeWalker(document.querySelector('main'),NodeFilter.SHOW_TEXT)
while(priceNodes.nextNode()){
 const text=priceNodes.currentNode
 if(text.data.includes('₹'))text.data=text.data.replace(/₹([\d,]+)/g,(_,amount)=>'₹'+Number(amount.replaceAll(',','')).toLocaleString('en-IN'))
}
const form=q('.vq')
if(form){
 const {origin,destination,departure,return:end}=form.elements
 const travellerValue=form.elements.travellers
 const travellerLabel=form.querySelector('[data-traveller-label]')
 if(travellerValue&&travellerLabel){
  const updateTravellerCount=value=>{
   travellerValue.value=value
   travellerLabel.textContent=`${value} Adult${value===1?'':'s'}`
   all('[data-traveller-option]').forEach(option=>{
    const selected=Number(option.dataset.travellerOption)===value
    option.classList.toggle('active',selected)
    option.querySelector('.traveller-check').textContent=selected?'✓':''
   })
  }
  all('[data-traveller-option]').forEach(option=>option.onclick=()=>updateTravellerCount(Number(option.dataset.travellerOption)))
 }
 if(origin)q('[data-reverse]').onclick=()=>[origin.value,destination.value]=[destination.value,origin.value]
 if(end){
 departure.onchange=()=>{setDateMinimum(end,departure.value);if(end.value&&end.value<departure.value)setDateInput(end,addDaysToISO(departure.value,7))}
 departure.onchange()
 }
 all('[data-method]').forEach(btn=>btn.onclick=()=>{
 all('[data-method]').forEach(b=>b.classList.toggle('vactive',b===btn))
 if(origin){
 if(btn.dataset.method==='2'){location.href='/planner?destination='+encodeURIComponent(destination.value);return}
 end.closest('label').hidden=end.disabled=btn.dataset.method==='1'
 }else{let field=form.elements.stay||document.createElement('input');field.type='hidden';field.name='stay';field.value=btn.textContent;form.append(field);destination.value='Bali'}
 })
}
if(q('[data-bali]')){
 const toggle=visible=>{q('[data-bali]').hidden=!visible;q('.vresults').style.setProperty('--cols',visible?'1fr 3fr 1.85fr':'1fr 4fr')}
 q('[data-list]').onclick=()=>toggle(false);q('[data-both]').onclick=()=>toggle(true)
}
const carrier=new URLSearchParams(location.search).get('airline')
for(const input of all('[data-filter]'))if(input.value===carrier){input.checked=true;input.dispatchEvent(new Event('change',{bubbles:true}))}
for(const btn of all('[data-code]'))btn.onclick=async()=>{
 sessionStorage.setItem('promo:'+btn.dataset.kind,btn.dataset.code)
 btn.textContent='Applied ✓'
 try{await navigator.clipboard.writeText(btn.dataset.code)}catch{}
}
document.addEventListener('click',event=>{for(const menu of all('.vbar details'))if(!menu.contains(event.target))menu.open=false})
if(q('#lookup')){
 for(const [name,region] of [['Singapore','Asia'],['Maldives','Asia'],['Monaco','Europe'],['Malta','Europe'],['Seychelles','Africa'],['Mauritius','Africa'],['Barbados','North America'],['Samoa','Oceania']]){
 if(!window.GEO.some(c=>c.name===name))window.GEO.push({name,region})
 }
 let region='',letter=''
 const key=q('#lookup'),target=q('#az'),tiles=all('.vphoto')
 const guide=name=>['India','Japan','France','Indonesia','Switzerland'].includes(name)?'/country/'+name.toLowerCase():'/planner?destination='+encodeURIComponent(name)
 function draw(){
 const matches=name=>name.toLowerCase().includes(key.value.toLowerCase())&&name.startsWith(letter)
 const places=window.GEO.filter(c=>matches(c.name)&&(!region||c.region===region)).sort((a,b)=>a.name.localeCompare(b.name))
 target.replaceChildren()
 for(const place of places){const a=document.createElement('a');a.textContent=place.name;a.href=guide(place.name);target.append(a)}
 if(!places.length)target.textContent='No matching countries.'
 tiles.forEach(tile=>{const label=tile.querySelector('b').textContent
 const name=({UAE:'United Arab Emirates','United States':'United States of America'})[label]||label;tile.hidden=!matches(name)||!!region&&!places.some(c=>c.name===name)})
 }
 all('[data-region],[data-letter]').forEach(b=>b.onclick=()=>{
 const prop='region' in b.dataset?'region':'letter'
 if(prop==='region')region=b.dataset.region;else letter=b.dataset.letter
 all('[data-'+prop+']').forEach(a=>a.classList.toggle('vactive',a===b));draw()
 })
 key.oninput=draw;draw();if(location.hash)key.focus()
 document.addEventListener('keydown',e=>{if((e.ctrlKey||e.metaKey)&&e.key==='k'){e.preventDefault();key.focus()}})
}
if(q('[data-group]'))q('[data-group]').form.onsubmit=e=>e.target.elements.prompt.value=q('[data-group]').value+' · '+q('[data-start]').value
for(const canvas of all('canvas[data-model]')){
 const name=canvas.dataset.model
 Promise.all([import('./exhibit.js'),import('./terrain.js')]).then(async ([{mount},{getTerrain}])=>{
 const host=canvas.parentNode
 mount(canvas,name,matchMedia('(prefers-reduced-motion: reduce)').matches,true,await getTerrain(name))
 all('[data-z]').forEach(b=>b.onclick=()=>host.zoomModel(+b.dataset.z))
 q('[data-spinmap]').onclick=event=>event.currentTarget.setAttribute('aria-pressed',String(host.spinModel()))
 host.addEventListener('landmark',e=>{
 const link=all('.vpin').find(a=>a.dataset.info===e.detail)
 location.href=link?.href||'/planner?destination='+encodeURIComponent(e.detail)
 })
 })
}
for(const b of all('[data-show]'))b.onclick=()=>{
 const image=new Image();image.src='/images/travel/'+b.dataset.show+'.jpg';image.alt=b.textContent
 q('#viewContent').replaceChildren(image);q('#viewer').showModal()
}
const choice=q('#choice')
if(choice){
 const f=choice.elements
 function sync(){
 const room=q('[name=room]:checked'),rate=+choice.dataset.base+(room?+room.dataset.price:0)
 let units=+f.travellers.value
 if(room)units=Math.ceil(units/2)*Math.max(1,daysBetweenISO(f.departure.value,f.return.value))
 const total=Math.round(rate*(1+Number(f.fare?.value||0)*.5))*units+all('[data-seat-cost]:checked').reduce((sum,el)=>sum+Number(el.dataset.seatCost)*units,0)
 q('[data-amount]').textContent=Number.isFinite(total)?'₹'+total.toLocaleString('en-IN'):'Choose dates'
 if(f.berth)q('[data-deck]').textContent=({U:'Upper',L:'Lower',M:'Middle'})[f.berth.value[0]]+(f.coach?' berth':' deck · Sleeper')
 q('[data-seat]').textContent=f.seat?`Seat ${f.seat.value} · ${/[AJ]$/.test(f.seat.value)?'Window':/[CDFG]$/.test(f.seat.value)?'Aisle':'Middle'}`:f.berth?[f.coach?.value,f.berth.value].join(' '):''
 q('[data-cabin]').textContent=room?room.closest('label').querySelector('b').firstChild.textContent:q('[name=fare]:checked')?.nextElementSibling?.textContent||''
 if(q('[data-passengers]')){
  q('[data-passengers]').textContent=units+(units===1?' traveller':' travellers')
  q('[data-weight]').textContent=[20,40,50][f.fare.value]+' kg'
 }
 all('[data-berth]').forEach(b=>b.classList.toggle('chosen',b.dataset.berth===f.berth.value))
 if(f.return)setDateMinimum(f.return,f.departure.value)
 }
 all('[data-berth]').forEach(b=>b.onclick=()=>{f.berth.value=b.dataset.berth;sync()})
 if(f.seat){
  const cabin=s=>parseInt(s)<14?2:parseInt(s)<20?1:0
  const matchSeat=()=>{if(cabin(f.seat.value)!==Number(f.fare.value))f.seat.value=['20E','14E','10E'][f.fare.value]}
  matchSeat()
  choice.addEventListener('input',event=>{
   if(event.target.name==='fare')matchSeat()
   if(event.target.name==='seat')f.fare.value=String(cabin(f.seat.value))
  },true)
 }
 choice.oninput=sync;sync()
 if(f.seat)q('.vrows').scrollTop=Math.max(0,q('[name=seat]:checked').closest('div').offsetTop-q('.vrows').offsetTop-110)
}
if(q('.vroom')){
 const room=q('.vroom'),img=room.querySelector('img')
 let x=0,y=0,z=1.08
 function move(){
 const clamp=(a,b)=>Math.max(-b,Math.min(a,b))
 x=clamp(x,room.clientWidth*(z-1)/2);y=clamp(y,room.clientHeight*(z-1)/2)
 img.style.transform='translate('+x+'px,'+y+'px) scale('+z+')'
 }
 img.onpointerdown=e=>img.setPointerCapture(e.pointerId)
 img.onpointermove=e=>{if(img.hasPointerCapture(e.pointerId)){x+=e.movementX;y+=e.movementY;move()}}
 all('[data-roompic]').forEach(b=>b.onclick=()=>{all('[data-roompic]').forEach(other=>other.setAttribute('aria-pressed',String(b===other)))
 img.src=b.querySelector('img').src;img.alt=b.textContent.trim();x=y=0;z=1.12;move()
 if(!matchMedia('(prefers-reduced-motion: reduce)').matches)img.animate([{opacity:.38},{opacity:1}],{duration:420})})
 all('[data-zoom]').forEach(b=>b.onclick=()=>{z=Math.min(3,Math.max(1,z+Number(b.dataset.zoom)));move()})
 q('[data-expand]').onclick=()=>document.fullscreenElement?document.exitFullscreen():room.requestFullscreen()
 move()
}
if(q('[data-plane]'))import('./aircraft.js').catch(error=>{console.error(error);q('.vcraft').textContent='3D unavailable. Choose a seat from the seat map.';q('[data-focus-seat]')?.setAttribute('hidden','')})
const checkout=q('#checkout')
if(checkout){
 const f=checkout.elements,kind=checkout.dataset.kind,base=+checkout.dataset.subtotal
 const money=n=>'₹'+n.toLocaleString('en-IN')
 f.promo.value=sessionStorage.getItem('promo:'+kind)||''
 checkout.oninput=()=>{
 const extras=all('[data-extra]:checked').reduce((n,b)=>n+Number(b.dataset.extra),0)*Number(f.travellers.value)
 const deals={
  flight:{FLY25:[.25,5000],TRAVEL15:[.15],JAPAN10:[checkout.dataset.destination==='Tokyo'?.10:0,8000]},
  hotel:{STAY15:[.15],HOTEL10:[.10,5000],RESORT15:[/resort/i.test(checkout.dataset.property)?.15:0]},
  package:{HOLIDAY10:[.10,10000]},train:{TRAIN750:[.1,750]},bus:{BUS15:[.15]}
 }
 const deal=deals[kind]?.[f.promo.value]
 const [rate,cap]=Array.isArray(deal)?deal:[0]
 const discount=Math.min(cap||base,Math.round(base*rate))
 const cost=base-discount+extras,tax=Math.round(cost*.05)
 q('[data-discount]').textContent=discount?'Savings −'+money(discount):f.promo.value?'Code does not apply':''
 q('[data-extras]').textContent=money(extras);q('[data-tax]').textContent=money(tax);q('[data-total]').textContent=money(cost+tax)
 }
 checkout.oninput()
}
const offerCarousel=q('[data-offer-carousel]')
let offerPosition=0
function renderOfferCarousel(){
 if(!offerCarousel)return
 const track=offerCarousel.querySelector('[data-offer-track]')
 const cards=[...track.querySelectorAll('[data-section]')]
 const visible=cards.filter(card=>!card.hidden)
 const perPage=Number.parseInt(getComputedStyle(offerCarousel).getPropertyValue('--offer-visible'),10)||3
 offerPosition=Math.max(0,Math.min(offerPosition,Math.max(0,visible.length-perPage)))
 const first=visible[offerPosition]
 const gap=Number.parseFloat(getComputedStyle(track).columnGap)||0
 const distance=first?first.getBoundingClientRect().width+gap:0
 track.style.transform=`translateX(${-offerPosition*distance}px)`
 const end=Math.min(visible.length,offerPosition+perPage)
 cards.forEach(card=>{
  const index=visible.indexOf(card)
  const offscreen=card.hidden||index<offerPosition||index>=end
  card.setAttribute('aria-hidden',String(offscreen))
  card.inert=offscreen
 })
 const count=q('[data-offer-count]')
 if(count)count.textContent=visible.length?`${offerPosition+1}–${end} of ${visible.length}`:'No offers'
 all('[data-offer-step]').forEach(button=>{
  button.disabled=offerPosition===(button.dataset.offerStep==='-1'?0:Math.max(0,visible.length-perPage))
 })
}
all('[data-offer-step]').forEach(button=>button.addEventListener('click',()=>{
 const visible=offerCarousel?.querySelectorAll('[data-section]:not([hidden])').length||0
 const perPage=Number.parseInt(getComputedStyle(offerCarousel).getPropertyValue('--offer-visible'),10)||3
 offerPosition=Math.max(0,Math.min(offerPosition+Number(button.dataset.offerStep),Math.max(0,visible-perPage)))
 renderOfferCarousel()
}))
window.addEventListener('resize',renderOfferCarousel,{passive:true})
renderOfferCarousel()
function filterBy(name){
 all('[data-section]').forEach(card=>card.hidden=!!name&&name!==card.dataset.section)
 all('[data-filterby]').forEach(b=>b.classList.toggle('vactive',b.dataset.filterby===name))
 renderOfferCarousel()
}
all('[data-filterby]').forEach(b=>b.onclick=()=>filterBy(b.dataset.filterby))
if(all('[data-filterby]').length)filterBy(all('[data-filterby]')[0].dataset.filterby)
let featured=1
for(const b of all('[data-category],[data-step]'))b.onclick=()=>{
 const items=all('[data-feature]')
 featured=b.dataset.category!==undefined?Number(b.dataset.category):(featured+Number(b.dataset.step)+items.length)%items.length
 items.forEach((el,i)=>el.hidden=i!==featured)
 items[featured].scrollIntoView({block:'center'})
}
if(q('#voyages')){
 const f=q('#voyages').elements
 q('#voyages').onsubmit=e=>{
 e.preventDefault();filterBy('Cruises')
 all('[data-regionname]').forEach(el=>{if(f.region.value&&el.dataset.regionname!==f.region.value)el.hidden=true})
 q('[data-regionname]:not([hidden])').scrollIntoView({block:'center'})
 }
 all('[data-quote]').forEach(b=>b.onclick=()=>{
 const message=q('#quote textarea')
 message.value=b.dataset.quote+' · '+f.window.value+' · '+f.guests.value+' travellers'
 message.focus()
 })
}
if(q('#files')){
 const checks=all('[data-prep]')
 const key='visa:'+location.search
 const refresh=()=>{
 const selected=checks.filter(c=>c.checked).map(c=>c.dataset.prep)
 localStorage.setItem(key,JSON.stringify(selected));q('progress').value=selected.length
 q('#status output').textContent=selected.length+' of '+checks.length+' prepared'
 }
 checks.forEach(c=>{c.checked=JSON.parse(localStorage.getItem(key)||'[]').includes(c.dataset.prep);c.onchange=refresh});refresh()
 q('#files').onchange=e=>{
 for(const file of e.target.files){
 if(!['application/pdf','image/jpeg','image/png'].includes(file.type))continue
 const row=document.createElement('div'),a=document.createElement('a'),remove=document.createElement('button')
 a.href=URL.createObjectURL(file);a.target='_blank';a.rel='noopener';a.textContent=file.name
 remove.textContent='　Remove ×';remove.onclick=()=>{URL.revokeObjectURL(a.href);row.remove()}
 row.append(a,remove);q('#docs').append(row)
 }
 e.target.value=''
 }
}
if(q('[data-profile]')){
 const prefix='profile:'+q('[data-profile]').dataset.profile+':'
 for(const field of all('[data-pref]')){
 const key=prefix+field.dataset.pref
 const property=field.type==='checkbox'?'checked':'value'
 if(localStorage.getItem(key))field[property]=JSON.parse(localStorage.getItem(key))
 field.onchange=()=>localStorage.setItem(key,JSON.stringify(field[property]))
 }
 const key=prefix+'members',people=JSON.parse(localStorage.getItem(key)||'[]')
 function render(){
 q('#members').replaceChildren()
 people.forEach((name,i)=>{
 const b=document.createElement('button');b.className='vbox';b.textContent=name+'　×';b.title='Remove traveller'
 b.onclick=()=>{people.splice(i,1);render()};q('#members').append(b)
 })
 localStorage.setItem(key,JSON.stringify(people))
 }
 render()
 q('#member').onsubmit=e=>{e.preventDefault();people.push(e.target.elements.person.value);e.target.reset();render()}
}
import {savedPath} from './saved.js'
if(q('[data-saved]')){
 const saved=q('[data-saved]')
 for(const key of Object.keys(localStorage).filter(key=>key.startsWith('favorite:'))){
 const name=key.slice(9),row=document.createElement('div'),link=document.createElement('a'),remove=document.createElement('button')
 row.className='vbox vrow';link.href=savedPath(name);link.textContent=name+' →';remove.textContent='Remove ×'
 remove.onclick=()=>{localStorage.removeItem(key);row.remove();if(!saved.childElementCount)saved.textContent='Tap a heart to save a destination.'};row.append(link,remove);saved.append(row)
 }
 if(!saved.childElementCount)saved.textContent='Tap a heart to save a destination.'
}
if(q('.vland')){
 let active=0
 const list=all('[data-land]'),host=q('.vland')
 const set=i=>{
 active=(i+list.length)%list.length
 const current=list[active]
 list.forEach(el=>el.setAttribute('aria-pressed',String(el===current)))
 host.style.setProperty('--land','url("'+current.querySelector('img').src+'")')
 q('[data-visit]').href='/world?country='+encodeURIComponent(current.dataset.focus)
 q('.vlandnav span').textContent=current.dataset.city
 }
 list.forEach((b,i)=>b.onclick=()=>set(i))
 all('[data-land-step]').forEach(b=>b.onclick=()=>set(active+Number(b.dataset.landStep)))
 let start
 host.onpointerdown=e=>{start=e.clientX}
 host.onpointerup=e=>{if(Math.abs(e.clientX-start)>40)set(active+Math.sign(start-e.clientX))}
 set(0)
}
if(q('[data-bali]')){
 const map=q('.stay-map')
 const inner=q('.map-inner')
 let drag
 inner.addEventListener('pointerdown',e=>{
 if(e.target.closest('button'))return
 drag=[e.clientX+map.scrollLeft,e.clientY+map.scrollTop]
 inner.setPointerCapture(e.pointerId)
 })
 inner.addEventListener('pointermove',e=>{
 if(inner.hasPointerCapture(e.pointerId))map.scrollTo(drag[0]-e.clientX,drag[1]-e.clientY)
 })
 q('[data-mapzoom="1"]').addEventListener('click',()=>map.scrollTo(0,0))
}
const direct=all('.vbar>a:not(.vlogo)').find(a=>a.pathname===location.pathname&&!a.hash)
const activeLink=direct||q(location.pathname.match(/^\/(book|flights|trains|buses|hotels|search)(\/|$)/)?'.vbar details:nth-of-type(2)':'.vbar details:first-of-type')
if(activeLink) (activeLink.closest('details')||activeLink).setAttribute('aria-current','page')
for(const menu of all('.vbar details')){
 menu.addEventListener('keydown',e=>{if(e.key==='Escape'){menu.open=false;menu.querySelector('summary').focus()}})
 menu.addEventListener('toggle',()=>{if(menu.open)for(const other of all('.vbar details'))if(menu!==other)other.open=false})
}

const transport=q('[data-ground]')
if(transport)import('./ground.js').then(module=>{
 module.startGround(transport)
 transport.closest('.vpano').classList.add('moving')
}).catch(()=>transport.parentNode.hidden=true)

all('[data-stay-scene]').forEach(button=>button.onclick=()=>{
 const hero=button.closest('.vpano')
 const image=new Image()
 hero.dataset.scenery=button.dataset.stayScene
 image.onload=()=>{
  if(hero.dataset.scenery!==button.dataset.stayScene)return
  hero.style.setProperty('--bg','url('+image.src+')')
  all('[data-stay-scene]').forEach(el=>el.setAttribute('aria-pressed',String(el===button)))
 }
 image.src='/images/travel/'+button.dataset.stayScene+'.jpg'
})

const coachForm=q('.coach-preview')
if(coachForm){
 const field=coachForm.elements.berth
 field.onchange=()=>all('[data-preview-seat]').forEach(button=>{
  button.setAttribute('aria-pressed',String(field.value===button.dataset.previewSeat))
 })
 for(const button of all('[data-preview-seat]'))button.onclick=()=>{
  field.value=button.dataset.previewSeat
  field.onchange()
 }
}

const sleeper=document.querySelector('.sleeper-scene')
if(sleeper){
 const open=document.querySelector('[data-sleep]')
 let restart
 open.onclick=async()=>{
  open.disabled=true
  try{
   if(sleeper.hidden){
    if(!restart)restart=(await import('./sleeper.js')).tour(sleeper)
    sleeper.hidden=false
    restart()
   }else sleeper.hidden=true
   document.querySelector('.vberth').hidden=!sleeper.hidden
   open.textContent=sleeper.hidden?'3D tour':'Photo'
  }catch{open.textContent='3D unavailable';return}
  open.disabled=false
 }
 sleeper.querySelector('[data-sleep-full]').onclick=()=>document.fullscreenElement?document.exitFullscreen():sleeper.requestFullscreen()
}

