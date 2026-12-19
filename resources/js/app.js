import { addDaysToISO, setDateInput, setDateMinimum } from './date-controls.js';

const nav = document.querySelector('[data-nav]');
document.querySelector('[data-menu]')?.addEventListener('click', (event) => {
    const open = nav.classList.toggle('open');
    event.currentTarget.setAttribute('aria-expanded', String(open));
});

const form = document.querySelector('.query');
if (form) {
    const {origin,destination,departure} = form.elements;
    const defaults = {flight:['New Delhi (DEL)','Goa (GOI)'],hotel:['','Bali'],train:['Mumbai','Delhi'],bus:['Delhi','Manali'],experience:['','Bali'],package:['','Japan'],visa:['','Indonesia']};
    function choose(tab,reset){
        const type = tab.dataset.service;
        form.elements.type.value = type;
        document.querySelectorAll('[data-service]').forEach(b=>b.classList.toggle('active',b===tab));
        origin.disabled = !defaults[type][0];
        origin.parentElement.hidden = form.querySelector('[data-swap]').hidden = origin.disabled;
        if(reset) [origin.value,destination.value] = defaults[type];
        const stay=type==='hotel';
        destination.parentElement.firstChild.textContent=stay?'Destination':'To';
        departure.parentElement.firstChild.textContent=stay?'Check-in':'Departure';
        form.elements.return.parentElement.firstChild.textContent=stay?'Check-out':'Return';
        const travellers=form.elements.travellers;
        travellers.parentElement.firstChild.textContent=stay?'Guests / Rooms':type==='flight'?'Travellers / Class':'Travellers';
        for(const option of travellers.options){
            const n=Number(option.value);
            option.textContent=stay?n+' guests · '+Math.ceil(n/2)+' room(s)':n+' traveller'+(n>1?'s':'')+(type==='flight'?' · Economy':'');
        }
        form.action = type==='visa'?'/support':'/search';
    }
    document.querySelectorAll('[data-service]').forEach(tab=>{
        tab.onclick=()=>choose(tab,true);
        if(tab.classList.contains('active')) choose(tab,!location.search.includes('destination='));
    });
    form.querySelector('[data-swap]').onclick=()=>[origin.value,destination.value]=[destination.value,origin.value];
    departure.onchange=()=>{
        const end=form.elements.return;
        setDateMinimum(end, departure.value);
        if(departure.value && end.value && end.value<departure.value) setDateInput(end, addDaysToISO(departure.value, 7));
    };
    departure.onchange();
}
document.querySelectorAll('[data-slide]').forEach(b=>b.onclick=()=>{
    const list=document.querySelector('.strip');
    if(+b.dataset.slide>0) list.append(list.firstElementChild);
    else list.prepend(list.lastElementChild);
});
document.querySelectorAll('[data-heart]').forEach(b=>{
    const key=()=> 'favorite:'+b.dataset.heart;
    b.innerHTML='<svg class="glyph" aria-hidden="true" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" fill="none"><use href="/travel-icons.svg#Heart"/></svg>'
    const refresh=()=>{
        const saved=!!localStorage.getItem(key())
        b.setAttribute('aria-pressed',String(saved))
        b.setAttribute('aria-label',(saved?'Unsave ':'Save ')+b.dataset.heart)
    }
    refresh()
    b.addEventListener('countrychange',refresh)
    b.onclick=()=>{
        if(localStorage.getItem(key()))localStorage.removeItem(key())
        else localStorage.setItem(key(),b.dataset.target||location.pathname+location.search)
        refresh()
    }
});
const filters=document.querySelector('.filters');
if(filters){
    const limit=filters.querySelector('[data-limit]');
    filters.onchange=filters.oninput=()=>{
        const providers=Array.from(filters.querySelectorAll('[data-filter]:checked'),el=>el.value);
        filters.querySelector('output').textContent='₹'+Number(limit.value).toLocaleString('en-IN');
        const checked=key=>Array.from(filters.querySelectorAll('[data-'+key+']:checked'),el=>el.value);
        const periods=checked('period'), amenities=checked('amenity');
        document.querySelectorAll('.fare').forEach(el=>el.hidden=el.dataset.price>+limit.value ||
            +el.dataset.ratingValue<+(filters.querySelector('[data-rating]')?.value||0) ||
            amenities.some(a=>!el.dataset.features.split('|').includes(a)) ||
            (periods.length&&!periods.includes(String(Math.floor(((+el.dataset.hour+18)%24)/6)))) ||
            (providers.length&&!providers.includes(el.dataset.provider)) ||
            Boolean(filters.querySelector('[data-direct]:checked')&&el.dataset.stops!=='Nonstop'));
        document.querySelector('[data-count]').textContent=document.querySelectorAll('.fare:not([hidden])').length;
        document.querySelectorAll('[data-marker]').forEach(b=>b.hidden=document.getElementById('offer-'+b.dataset.marker).hidden);
        if(document.querySelector('[data-mapcard]'))document.querySelector('[data-mapcard]').hidden=true;
        document.querySelectorAll('.fare[hidden] [data-pick]').forEach(b=>{b.checked=false;b.onchange()});
        document.querySelector('[data-empty]').hidden=!!document.querySelector('.fare:not([hidden])');
    };
    filters.querySelector('[data-reset]').onclick=()=>{
        filters.querySelectorAll('input').forEach(el=>el.checked=false);
        filters.querySelectorAll('select').forEach(el=>el.selectedIndex=0);limit.value=limit.max;
        filters.oninput();
    };
}


if(document.querySelector('#earth'))import('./globe.js').then(m=>m.explorer());
import './interactions.js';
import('./bootstrap-selects.js');
import('./ui-buttons.js');
if(document.querySelector('.stage'))import('./journey.js');
if(document.querySelector('.vbar'))import('./voy.js');
