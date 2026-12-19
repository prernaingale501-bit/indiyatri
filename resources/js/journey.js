import {getTerrain} from './terrain.js';
import {addDaysToISO} from './date-controls.js';
const q=s=>document.querySelector(s), all=s=>[...document.querySelectorAll(s)];
const stage=q('.stage'), modal=q('#viewer'), box=q('#viewContent');
const reduce=matchMedia('(prefers-reduced-motion: reduce)').matches;
function resize(){stage.style.zoom=innerWidth<760?Math.min(1.38,document.documentElement.clientWidth/390):document.documentElement.clientWidth/Number(stage.dataset.width)}
resize();addEventListener('resize',resize);

if(q('.vista')&&!reduce)for(let i=0;i<15;i++){
 const petal=document.createElement('i');petal.className='petal';petal.style.left=(i*6)+'%';
 petal.style.animationDelay=-i*1.87+'s';petal.style.animationDuration=9+i%5+'s';q('.vista').append(petal);
}
function add(tag,text,action,parent=box){
 const node=document.createElement(tag);node.textContent=text;
 if(typeof action==='function')node.onclick=action;
 else if(action)node.href=action;
 parent.append(node);return node;
}
function open(title){
 box.replaceChildren();add('h2',title);
 if(!modal.open)modal.showModal();
 modal.scrollTop=0;
}
function directory(){
 open('Explore countries');
 const field=add('input','');field.type='search';field.placeholder='Search countries';field.className='form-control';
 const results=add('div','');
 field.oninput=()=>{
 results.replaceChildren();
 const matches=window.GEO.filter(g=>g.name.toLowerCase().includes(field.value.toLowerCase())).sort((a,b)=>a.name.localeCompare(b.name));
 for(const {name} of matches)add('a',name,name==='Japan'?'/destinations/japan':'/explore?country='+encodeURIComponent(name),results);
 if(!matches.length)results.textContent='No matching country.';
 };
 field.oninput();field.focus();
}
all('[data-directory]').forEach(b=>b.onclick=directory);
if(location.hash==='#countries')directory();
q('[data-lookup]').onclick=e=>{e.preventDefault();if(q('[data-country]'))q('[data-country]').focus();else directory()};
addEventListener('keydown',e=>{if((e.metaKey||e.ctrlKey)&&e.key.toLowerCase()==='k'){e.preventDefault();q('[data-lookup]').click()}});

const notes={
 Tokyo:'Visit Asakusa in the morning, then follow the Sumida River before an evening in Shibuya.',
 Kyoto:'Start at Fushimi Inari and walk through the hillside lanes of Higashiyama to Gion.',
 Osaka:'Explore the castle gardens and try takoyaki beside the Dotonbori canal.',
 Hiroshima:'Spend the morning at Peace Memorial Park and the afternoon on Miyajima.',
 Hokkaido:'Pair Sapporo with a day in Otaru. Visit in winter for snow or summer for wildflowers.',
 Okinawa:'Visit Shuri and explore the beaches and coral shores of the Kerama Islands.',
 Sapporo:'Walk through Odori Park and explore the food stalls around Susukino.',
 'Mount Fuji':'Stay near Lake Kawaguchi for a chance to see the summit at dawn.',
 Spring:'March to May · Cherry blossom walks in Tokyo and Kyoto.',Summer:'June to August · Festivals, mountain trails and coastal escapes.',Autumn:'September to November · Maple gardens and temple walks.',Winter:'December to February · Snow, skiing and hot springs.',
 Seasons:'Spring for blossoms, summer for festivals, autumn for foliage and winter for the ski slopes.',
 'Travel Insights':'Search for a country and select its itinerary to compare travel pace, transport and stay budgets.',
 Visa:'Check current entry rules with the Japanese embassy before departure.',Currency:'Japanese yen (JPY). Keep some cash available for small shops.',Language:'Japanese. Save your accommodation address in Japanese for local journeys.',
 'Getting Around':'Link the major cities by Shinkansen and use urban rail for neighbourhood trips.',
 'Time Zone':'Japan Standard Time · UTC +9','Avg. Daily Budget':'The itinerary example allows ₹12,000 to ₹18,000 per person per day.',
 'Travel Tips':'Group visits by neighbourhood and allow time for station transfers.',
 'Tea Ceremony':'Try a guided matcha preparation and tasting in Kyoto.',Kimono:'Visit a Kyoto dressing studio before a walk through Gion.',Onsen:'Plan a hot spring stay in Hakone or the mountains of Hokkaido.',
 'Bullet Train':'Ride the Tokaido Shinkansen between Tokyo, Kyoto and Osaka.',
 'Japanese Cuisine':'Explore a market in Kyoto or try street food in Osaka.',Akihabara:'Visit the arcades and electronics shops near Akihabara Station.',
 'Futuristic Tokyo':'Explore the waterfront at Odaiba and the skyline of Shinjuku.'
};
function info(title){
 open(title);
 const city=['Tokyo','Kyoto','Osaka','Hokkaido'].includes(title)?title.toLowerCase():title==='Mount Fuji'?'fuji':null;
 if(city){const photo=add('img','');photo.src=city==='fuji'||city==='hokkaido'?'/images/travel/'+(city==='fuji'?'fuji':'snow')+'.jpg':'/images/'+city+'.webp';photo.className='tour-image'}
 const text=notes[title]||(/flower|sakura|blossom|hanami/i.test(title)?notes.Spring: /food|cuisine/i.test(title)?notes['Japanese Cuisine']: /nature|scenic|adventure/i.test(title)?notes['Mount Fuji']:/innovation|technolog|anime|shopping|cities/i.test(title)?notes.Akihabara: /culture|temple/i.test(title)?notes.Kyoto:'Choose your travel dates and pace to add this stop to your trip.');
 add('p',text);
 add('a','Plan this trip →','/planner?destination='+encodeURIComponent(q('.spotlight h2')?.textContent||'Japan')+'&city='+encodeURIComponent(title));
 add('a','Travel guide','/destinations/japan?view=discover');
}
all('[data-info]').forEach(b=>b.onclick=()=>info(b.dataset.info));
all('[data-collection]').forEach(b=>b.onclick=()=>{
 open(b.dataset.collection==='cities'?'Cities in Japan':'Experiences in Japan');
 const items=b.dataset.collection==='cities'?['Tokyo','Kyoto','Osaka','Mount Fuji','Hiroshima','Hokkaido','Okinawa','Sapporo']:['Tea Ceremony','Kimono','Onsen','Sakura','Bullet Train','Japanese Cuisine','Akihabara','Futuristic Tokyo'];
 for(const item of items)add('button',item,()=>info(item));
});
all('[data-move]').forEach(b=>b.onclick=()=>{
 const rail=q('#cities .railway');
 if(+b.dataset.move>0)rail.append(rail.firstElementChild);else rail.prepend(rail.lastElementChild);
 if(!reduce)rail.animate([{opacity:.5,transform:'translateX('+b.dataset.move*20+'px)'},{opacity:1,transform:'none'}],{duration:330});
});
function film(){
 const country=q('.spotlight h2')?.textContent||'Japan';
 const photos=country==='Japan'?['japan-hero','fuji','tokyo','kyoto','osaka','hokkaido']:country==='Indonesia'?['bali','resort','resort2','resort3']:['india','bali','swiss','japan-hero'];
 open(country==='Japan'?'Experience Japan':'Travel stories');
 const frame=add('div','');frame.className='film-frame';
 let index=0,timer;
 const count=add('p','');
 function slide(delta){
 index=(index+delta+photos.length)%photos.length;
 frame.replaceChildren();const img=add('img','',null,frame);img.src='/images/travel/'+({'japan-hero':'kimono',hokkaido:'snow',kyoto:'japan',osaka:'castle',india:'taj'}[photos[index]]||photos[index])+'.jpg';img.alt=photos[index];count.textContent=(index+1)+' / '+photos.length;
 }
 add('button','‹ Previous',()=>slide(-1));
 const toggle=add('button','Play',()=>{if(timer){clearInterval(timer);timer=null;toggle.textContent='Play'}else{timer=setInterval(()=>slide(1),5000);toggle.textContent='Pause'}});
 add('button','Next ›',()=>slide(1));slide(0);if(!reduce)toggle.click();
 modal.addEventListener('close',()=>clearInterval(timer),{once:true});
}
all('[data-film]').forEach(b=>b.onclick=film);
let slideIndex=0;
async function renderInline(host,name){
 const {mount}=await import('./exhibit.js');
 host.disposeModel?.();
 const canvas=document.createElement('canvas');canvas.tabIndex=0;canvas.setAttribute('aria-label',name+' · Drag to rotate');
 host.querySelector(':scope > canvas, :scope > svg')?.remove();host.prepend(canvas);
 host.disposeModel=mount(canvas,name,reduce,true,await getTerrain(name));
 if(host.classList.contains('viewport'))host.addEventListener('landmark',e=>info(e.detail));
}
for(const host of all('[data-relief]'))renderInline(host,host.dataset.relief);

all('[data-scene]').forEach(b=>b.onclick=()=>{
 slideIndex=(slideIndex+Number(b.dataset.scene)+4)%4;q('#slideNo').textContent='0'+(slideIndex+1);
 const sky=q('.scenery');
 sky.style.background=slideIndex?'linear-gradient(90deg,#102439b0,transparent),url(/images/'+['','tokyo','kyoto','osaka'][slideIndex]+'.webp) center/cover':'';
 sky.style.clipPath=slideIndex?'none':'';sky.style.maskImage=slideIndex?'none':'';
 if(!reduce)sky.animate([{opacity:.2},{opacity:1}],400);
});
all('[data-zoom]').forEach(b=>b.onclick=()=>{
 q('.viewport')?.zoomModel?.(Number(b.dataset.zoom));
});

const form=q('#builder');
if(form){
 let kind;
 all('[data-kind]').forEach(b=>b.onclick=()=>{
 kind=b.dataset.kind;all('[data-kind]').forEach(c=>c.classList.toggle('on',b===c));
 form.querySelector('.aqua').textContent=kind==='plan'?'Create Itinerary　✦':'Search '+b.textContent+' →';
 });
 q('[data-kind]').click();
 form.onsubmit=e=>{
 const f=form.elements;
 f.prompt.value=f.travellers.value+' travellers · '+f.departure.value;
 f.budget.value=15000*f.days.value*f.travellers.value;
 if(kind!=='plan'){
 e.preventDefault();
 location.href='/search?'+new URLSearchParams({type:kind,destination:'Japan',departure:f.departure.value,return:addDaysToISO(f.departure.value,f.days.value-1),travellers:f.travellers.value});
 }
 };
 const fullDays=q('[data-days-full]');
 if(fullDays)fullDays.onclick=e=>{e.preventDefault();open('Seven days in Japan');[...all('#days button').map(b=>b.dataset.info),'Nara and the temple gardens','Return to Tokyo and departure'].forEach((day,i)=>add('p','Day '+(i+1)+' · '+day));add('button','Customize itinerary',()=>{modal.close();form.scrollIntoView();form.elements.days.focus()})};
}
const artifacts={
 'Samurai Armor':['A symbol of honor, discipline and Japan’s rich warrior heritage.','Iron, lacquer, silk & leather','Status, protection and identity'],
 Kimono:['A wrapped robe with wide sleeves and a broad obi sash.','Silk, cotton or linen','Season, occasion and personal style'],
 'Tea Ceremony Set':['A bowl and bamboo whisk used to prepare matcha.','Glazed ceramics and bamboo','Hospitality and attention to detail'],
 Origami:['A folded paper crane, made from one square of paper.','Paper','Hope, peace and longevity']
};
let selected='Samurai Armor';
all('[data-artifact]').forEach(b=>b.onclick=()=>{
 selected=b.dataset.artifact;
 all('[data-artifact]').forEach(c=>c.classList.toggle('on',c===b));
 const panel=q('.heritage article'),[intro,material,meaning]=artifacts[selected];
 panel.querySelector('h2').textContent=selected;panel.querySelector('p').textContent=intro;
 panel.querySelector('div').textContent=material+' · '+meaning;
 renderInline(q('.exhibit'),selected);
});
q('[data-artifact]')?.classList.add('on');
all('[data-max]').forEach(b=>b.onclick=()=>displayModel(selected));
async function displayModel(name){
 open(name+' · 360°');
 const host=add('div','');
 const canvas=add('canvas','',null,host);canvas.tabIndex=0;
 add('p','Drag to rotate · Scroll to zoom · Arrow keys to turn');
 try{
 const {mount}=await import('./exhibit.js');
 if(!modal.open||!host.isConnected)return;
 const data=await getTerrain(name);
 if(!modal.open||!canvas.isConnected)return;
 const cleanup=mount(canvas,name,reduce,false,data);
 if(name==='Japan'||name==='Island'){
 const place=add('p','Select any location on the model.');
 host.addEventListener('landmark',e=>{place.textContent=e.detail+' · '+(notes[e.detail]||'Explore Japan');});
 add('button','Rotate / pause',()=>host.spinModel());
 add('button','Zoom in',()=>host.zoomModel(1.2));
 add('button','Zoom out',()=>host.zoomModel(.83));
 add('button','Reset',()=>host.zoomModel(1));
 }
 modal.addEventListener('close',cleanup,{once:true});
 }catch(error){
 host.textContent='3D rendering is unavailable in this browser.';
 add('button','View photo story',film);
 }
}
all('[data-model]').forEach(b=>b.onclick=()=>displayModel(b.dataset.model));

