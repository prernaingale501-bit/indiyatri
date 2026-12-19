import {savedPath} from './saved.js'
import {daysBetweenISO} from './date-controls.js'
const $=selector=>document.querySelector(selector);
const all=selector=>[...document.querySelectorAll(selector)];
const viewer=$('#viewer'), content=$('#viewContent');
function open(title){
    const heading=document.createElement('h2');
    heading.textContent=title;
    content.replaceChildren(heading);
    viewer.showModal();
}
const galleries={
    stories:['india','kimono','bali','swiss'], japan:['fuji','kyoto','tokyo','castle','snow'],
    bali:['bali','hotel','resort','pool'], rooms:['suite','sleep','pool','villa'],
    aircraft:['business','seats','plane','flight'], train:['train','swiss','valley']
};
function gallery(name,images=galleries[name]){
    open(name[0].toUpperCase()+name.slice(1)+' · Photo tour');
    let index=0;
    const img=new Image(), controls=document.createElement('div');
    img.alt=name;img.className='tour-image';controls.className='actions';
    const count=document.createElement('span');
    function show(delta){index=(index+delta+images.length)%images.length;img.src='/images/travel/'+images[index]+'.jpg';count.textContent=(index+1)+' / '+images.length}
    for(const [label,delta] of [['‹ Previous',-1],['Next ›',1],['Zoom',0]]){
        const button=document.createElement('button');
        button.textContent=label;button.className='button';
        button.onclick=()=>delta?show(delta):img.classList.toggle('magnify');
        controls.append(button);
    }
    controls.append(count);content.append(img,controls);show(0);
    img.onpointermove=e=>img.style.objectPosition=(100*e.offsetX/img.clientWidth)+'% '+(100*e.offsetY/img.clientHeight)+'%';
}
all('[data-preview]').forEach(b=>b.onclick=()=>gallery(b.dataset.preview));
all('[data-favorites]').forEach(b=>b.onclick=()=>{
    open('Saved destinations');
    const names=Object.keys(localStorage).filter(k=>k.startsWith('favorite:')).map(k=>k.slice(9));
    if(!names.length)content.append('Select a heart on a destination to save it here.');
    for(const name of names){
        const a=document.createElement('a');
        a.className='button';a.textContent=name;
        a.href=savedPath(name);content.append(a);
    }
});
all('[data-share]').forEach(b=>b.onclick=async()=>{
    const url=b.dataset.share||location.href;
    try{await navigator.clipboard.writeText(url);b.textContent='Link copied'}catch{open('Copy link');content.append(url)}
});
let scale=1;
all('[data-scale]').forEach(b=>b.onclick=()=>{
    scale=b.dataset.scale==='1'?1:Math.max(.75,Math.min(2,scale*Number(b.dataset.scale)));
    $('.landscape').style.scale=scale;
});
const slides=all('.trends article');
function updateSlide(){
    const current=$('.trends article:nth-child(3) a'),link=$('[data-featured]');
    link.href=current.href;link.textContent='Explore '+current.parentElement.querySelector('button').dataset.heart+' →';
    all('[data-page]').forEach((button,i)=>button.textContent=slides.indexOf($('.trends article'))%3===i?'●':'○');
}
all('[data-slide]').forEach(b=>b.addEventListener('click',updateSlide));
all('[data-page]').forEach((button,i)=>button.onclick=()=>{
    $('.trends .strip').append(...slides.slice(i),...slides.slice(0,i));updateSlide();
});
function offerSummary(offer,target){
    const row=document.createElement('section');
    const link=offer.querySelector('a').cloneNode(true);
    row.className='box';
    row.append(offer.querySelector('h3').cloneNode(true),offer.dataset.name+' · ₹'+Number(offer.dataset.price).toLocaleString('en-IN'));
    if(offer.querySelector('.schedule'))row.append(offer.querySelector('.schedule').cloneNode(true));
    row.append(offer.querySelector('.perks').cloneNode(true),link);
    target.append(row);
}
all('[data-details]').forEach(b=>b.onclick=()=>{open('Flight details');offerSummary(b.closest('article'),content)});
all('[data-pick]').forEach(b=>b.onchange=()=>{$('[data-compare]').hidden=all('[data-pick]:checked').length<2});
$('[data-compare]')?.addEventListener('click',()=>{
    open('Compare flights');all('[data-pick]:checked').forEach(b=>offerSummary(b.closest('article'),content));
});
const calendar=$('[data-calendar]');
if(calendar){
    const field=calendar.nextElementSibling;
    let date=new Date(field.value+'T12:00:00');
    date.setDate(1);
    function render(){
        calendar.replaceChildren();
        const month=document.createElement('strong');
        month.textContent=date.toLocaleDateString('en-IN',{month:'long',year:'numeric'});
        function button(title,callback){
            const b=document.createElement('button');b.textContent=title;b.onclick=callback;calendar.append(b);return b;
        }
        button('‹',()=>{date.setMonth(date.getMonth()-1);render()});calendar.append(month);
        button('›',()=>{date.setMonth(date.getMonth()+1);render()});
        for(const day of 'SMTWTFS')calendar.append(Object.assign(document.createElement('b'),{textContent:day}));
        for(let i=0;i<date.getDay();i++)calendar.append(document.createElement('span'));
        for(let d=1;d<=new Date(date.getFullYear(),date.getMonth()+1,0).getDate();d++){
            const value=new Date(date.getFullYear(),date.getMonth(),d,12).toLocaleDateString('sv-SE');
            const b=button(d,()=>{field.value=value;field.onchange()});
            b.disabled=value<$('.query [name=departure]').min;b.classList.toggle('chosen',field.value===value);
        }
    }
    render();
}
all('[data-marker]').forEach(b=>b.onclick=()=>{
    const target=$('[data-mapcard]');
    target.replaceChildren();target.hidden=false;
    const close=document.createElement('button');close.textContent='×';close.onclick=()=>target.hidden=true;
    target.append(close);
    const image=$('#offer-'+b.dataset.marker+' img')?.cloneNode();
    if(image)target.append(image);
    offerSummary($('#offer-'+b.dataset.marker),target);
});
if($('[data-marker]') && innerWidth>900) $('[data-marker]').click();
all('[data-mode]').forEach(b=>b.onclick=()=>{
    $('.lodging').classList.toggle('expanded',b.dataset.mode==='map');
    all('[data-mode]').forEach(el=>el.classList.toggle('button',el===b));
});
let mapScale=1;
all('[data-mapzoom]').forEach(b=>b.onclick=()=>{
    mapScale=b.dataset.mapzoom==='1'?1:Math.min(3,Math.max(1,mapScale*b.dataset.mapzoom));
    $('.map-inner').style.width=mapScale*100+'%';
});
$('.stay-map [data-full]')?.addEventListener('click',()=>$('.stay-map').classList.toggle('large'));
const selection=$('.selection'), rupees=amount=>'₹'+amount.toLocaleString('en-IN');
const thumbs=all('[data-thumb]');
let photo=0;
function selectPhoto(i){
    photo=(i+thumbs.length)%thumbs.length;
    $('.photos img').src=thumbs[photo].querySelector('img').src;
    thumbs.forEach((t,index)=>t.classList.toggle('chosen',index===photo));
}
thumbs.forEach((t,i)=>t.onclick=()=>selectPhoto(i));
all('[data-photo]').forEach(b=>b.onclick=()=>selectPhoto(photo+Number(b.dataset.photo)));
if(selection&&$('[data-estimate]')){
    const f=selection.elements;
    const update=()=>{
        let total=Number(selection.dataset.rate);
        if(f.room){
            const nights=daysBetweenISO(f.departure.value,f.return.value);
            f.return.setCustomValidity(nights>0?'':'Choose a later check-out date.');
            total=(total+[0,6000,29500,92500][f.room.value])*Math.max(1,nights)*Math.ceil(f.travellers.value/2);
            $('[data-selected]').textContent=$('[name=room]:checked').nextElementSibling.textContent;
        } else{
            $('[data-allowance]').textContent=[20,40,50][f.fare.value]+' kg baggage';
            const fare=['Economy','Premium Economy','Business'][f.fare.value];
            total=Math.round(total*(1+Number(f.fare.value)/2))*f.travellers.value;
            $('[data-selected]').textContent=f.seat.value+' · '+fare;
            $('[data-seatinfo]').textContent=(/[AK]$/.test(f.seat.value)?'Window':f.seat.value.endsWith('E')?'Middle':'Aisle')+' · '+fare+' · '+[20,40,50][f.fare.value]+' kg baggage';
        }
        $('[data-estimate]').textContent=Number.isFinite(total)?'Subtotal '+rupees(total):'Choose dates';
    };
    selection.addEventListener('input',update);update();
}
$('[data-benefits]')?.addEventListener('click',()=>{open('Compare Fare Benefits');content.append('Economy · 20 kg and standard seating. Premium Economy · 40 kg and extra legroom. Business · 50 kg and priority boarding. All three sample fares include meals and Wi-Fi.')});
$('[data-dining]')?.addEventListener('click',()=>{open('Dining');content.append('Breakfast is included with this sample stay. Additional meals are excluded.')});
$('[data-reviews]')?.addEventListener('click',()=>{open('Reviews');content.append($('.stay-grid h1').nextElementSibling.textContent+' · Sample property rating. No traveller reviews yet.')});
const payment=$('.payment-demo');
if(payment){
    function describe(){payment.textContent=$('[name=payment_method]:checked').nextElementSibling.textContent+' selected · No payment details required.'}
    all('[name=payment_method]').forEach(b=>b.onchange=describe);describe();
}
all('[data-style]').forEach(b=>b.onclick=()=>{
    const prompt=$('#prompt');
    const list=prompt.value.split(', ').filter(Boolean);
    if(list.includes(b.textContent))list.splice(list.indexOf(b.textContent),1);
    else list.push(b.textContent);
    prompt.value=list.join(', ');
    b.setAttribute('aria-pressed',list.includes(b.textContent));
});
if($('#plan')){
    const budget=$('#budget');
    function allocation(){
        $('[data-budget]').textContent=rupees(+budget.value);
        $('[data-costs]').replaceChildren();
        for(const [label,ratio] of Object.entries({Stays:35,Transport:40,Experiences:25})){
            const p=document.createElement('p');
            p.textContent=label+' · '+rupees(Math.round(budget.value*ratio/100));
            $('[data-costs]').append(p);
        }
    }
    budget.oninput=allocation;allocation();
    const list=$('[data-preview-days]'), stops=JSON.parse(list.dataset.previewDays)
    const preview=()=>{
        list.replaceChildren()
        const count=Math.min(21,Math.max(2,+$('#days').value))
        for(let i=0;i<count;i++){
            const row=document.createElement('li'),label=document.createElement('b')
            label.textContent='Day '+(i+1)
            row.append(label,i===0?'Arrival, transfer and a relaxed orientation walk':i===count-1?'A slow final morning and departure':stops[(i-1)%stops.length])
            list.append(row)
        }
    }
    preview()
    $('#days').oninput=preview
    $('#destination').onchange=()=>{
        const query=new URLSearchParams()
        for(const name of ['destination','days','budget','pace'])query.set(name,$('#'+name).value)
        sessionStorage.setItem('iy-plan-notes',$('#prompt').value)
        location.assign('/planner?'+query+'#plan')
    }
    if(sessionStorage.getItem('iy-plan-notes')!==null){
        $('#prompt').value=sessionStorage.getItem('iy-plan-notes')
        sessionStorage.removeItem('iy-plan-notes')
    }
}
const days=$('[data-days]');
if(days){
    function refresh(){
        all('.editable').forEach((row,i)=>{
            row.querySelector('label').textContent='Day '+(i+1);
            row.querySelector('textarea').setAttribute('aria-label','Day '+(i+1));
            row.querySelector('button').disabled=days.children.length<=2;
        });
        $('[data-add]').disabled=days.children.length>=21;
    }
    days.onclick=e=>{if(e.target.matches('[data-remove]')){e.target.closest('.editable').remove();refresh()}};
    $('[data-add]').onclick=()=>{
        const row=days.firstElementChild.cloneNode(true);
        days.append(row);refresh();
        const field=row.querySelector('textarea');
        field.value='';field.focus();
    };
    refresh();
}
$('[data-tripshare]')?.addEventListener('click',async e=>{
    const b=e.currentTarget,text=b.dataset.tripshare;
    try{
        if(navigator.share)await navigator.share({text});
        else {await navigator.clipboard.writeText(text);b.textContent='Trip copied'}
    }catch(error){if(error.name!=='AbortError'){open('Copy trip');content.append(text)}}
});
const people=$('#people');
if(people){
    $('[data-people]').onclick=()=>{people.open=true};
    people.addEventListener('invalid',()=>people.open=true,true);

}
$('[data-copyref]')?.addEventListener('click',async e=>{
    const b=e.currentTarget;
    try{await navigator.clipboard.writeText(b.dataset.copyref);b.textContent='Copied'}
    catch{open('Booking reference');content.append(b.dataset.copyref)}
});

