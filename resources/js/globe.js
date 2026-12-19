import {surface} from './earth.js';
export function explorer(){
const GEO=window.GEO, $=s=>document.querySelector(s), A='/images/';
const islands={
 Singapore:[104,1],Maldives:[73,4],Mauritius:[57,-20],Seychelles:[55,-5],Bahrain:[51,26],Malta:[14,36],Monaco:[7,44],Andorra:[1.5,42.5],Liechtenstein:[9.5,47],Vatican:[12.45,41.9],'San Marino':[12.45,43.94],Barbados:[-59,13],Grenada:[-62,12],Dominica:[-61,15],'Saint Lucia':[-61,14],'Saint Kitts and Nevis':[-63,17],'Saint Vincent and the Grenadines':[-61,13],'Antigua and Barbuda':[-62,17],'Cabo Verde':[-24,16],'São Tomé and Príncipe':[7,0],Tonga:[-175,-21],Samoa:[-172,-14],Kiribati:[173,1],Palau:[134,7],Nauru:[167,0],Tuvalu:[179,-8],Micronesia:[158,7],'Marshall Islands':[171,7],Comoros:[44,-12]
};
for(const [name,[lon,lat]] of Object.entries(islands))GEO.push({name,lon,lat,region:'Explore '+name+' and build a personal itinerary.',rings:[]});
GEO.find(g=>g.name==='United States of America').name='United States';
const details=Object.fromEntries([...document.querySelectorAll('[data-place]')].map(a=>[a.dataset.place,a]));
const search=$('[data-country]'), preview=$('.spotlight'), canvas=$('#earth');
let rotate=false,goTo;
let rotation=74, tilt=26, scale=1.12, redraw=()=>{},current='India';
function zoom(f){goTo(rotation,tilt,Math.min(2.5,Math.max(.72,scale*f)))}
function showPreview(n){
 current=n;
 const india=n==='India';
 preview.querySelector('.postcard').classList.toggle('india',india);
 preview.querySelector('.numbers').hidden=!india;
 preview.querySelector('h2').dataset.flag=({India:'🇮🇳',Japan:'🇯🇵',Indonesia:'🇮🇩',Switzerland:'🇨🇭',Italy:'🇮🇹',France:'🇫🇷'})[n]||'◎';
 preview.querySelector('h2').style.fontSize=n.length>15?'19px':'32px';
 const link=details[n],country=GEO.find(g=>g.name===n);
 preview.querySelector('h2').textContent=n;
 preview.querySelector('p').textContent=india?'A land of timeless heritage, diverse cultures and unforgettable experiences.':link?.dataset.story||country?.region;
 const photo=({India:'taj',Japan:'fuji',Indonesia:'bali',France:'paris',Italy:'italy',Switzerland:'swiss','United States':'america'})[n];
 preview.querySelector('img').src=photo?A+'travel/'+photo+'.jpg':link?.querySelector('img').src||A+'travel/peak.jpg';
 const plan='/planner?destination='+encodeURIComponent(n);
 preview.querySelector('a').href=n==='Japan'&&location.pathname==='/world'?'/country/japan':link?.href||plan;
 preview.querySelector('a').textContent=(link?'Explore ':'Plan ')+n+' →';
 $('#planCountry').href=plan;
 $('#saveCountry').dataset.heart=n;
 $('#saveCountry').dataset.target='/world?country='+encodeURIComponent(n)
 $('#saveCountry').dispatchEvent(new Event('countrychange'))
}
function focus(n){
 if(rotate)$('[data-spin]').click();
 const g=GEO.find(c=>c.name===n);
 if(!g)return;
 showPreview(n);goTo(g.lon,g.lat,scale);
}
function initGlobe(){let c=$('#earth'),ctx=c.getContext('2d'),tex=new Image(),source=document.createElement('canvas'),pixels=null,drag=null,moved=false,marks=[];let rad=Math.PI/180;
const reduced=matchMedia('(prefers-reduced-motion: reduce)').matches;
let time=0,dirty=true,visible=true,aim=null,velocity=0,last=0;
const gpu=surface(c,()=>dirty=true);
if(gpu){c.width=960;c.height=960;ctx.scale(2,2);c.style.opacity=1}
if(!gpu)tex.src=A+'travel/earth.jpg';tex.onload=()=>{source.width=tex.width;source.height=tex.height;let x=source.getContext('2d',{willReadFrequently:true});x.drawImage(tex,0,0);function updateTexture(){
 pixels=x.getImageData(0,0,tex.width,tex.height).data;
 draw();
 }
 updateTexture();
 const cloud=new Image();cloud.onload=()=>{
 x.globalCompositeOperation='screen';x.globalAlpha=.58;x.drawImage(cloud,0,0,tex.width,tex.height);updateTexture();
 };cloud.src=A+'travel/clouds.jpg';};function project(lon,lat,R){let a=(lon-rotation)*rad,b=lat*rad,t=tilt*rad;let x=Math.cos(b)*Math.sin(a),y=Math.sin(b)*Math.cos(t)-Math.cos(b)*Math.cos(a)*Math.sin(t),z=Math.sin(b)*Math.sin(t)+Math.cos(b)*Math.cos(a)*Math.cos(t);return [240+R*x,240-R*y,z]}function draw(){
 if((!pixels&&!gpu)||!c.isConnected)return;
 const R=210*scale;
 if(gpu){gpu(rotation*rad,tilt*rad,R/240,time);ctx.clearRect(0,0,480,480)}
 else{let im=ctx.createImageData(480,480),d=im.data,t=tilt*rad,co=Math.cos(t),si=Math.sin(t);for(let y=0;y<480;y++)for(let x=0;x<480;x++){let nx=(x-240)/R,ny=(240-y)/R,q=1-nx*nx-ny*ny;if(q<0)continue;let z=Math.sqrt(q),lat=Math.asin(ny*co+z*si),lon=Math.atan2(nx,z*co-ny*si)+rotation*rad,tx=Math.floor((((lon/rad+180)%360+360)%360)/360*tex.width),ty=Math.max(0,Math.min(tex.height-1,Math.floor((90-lat/rad)/180*tex.height))),j=(ty*tex.width+tx)*4,i=(y*480+x)*4,light=.84+.36*Math.max(0,z*.76-nx*.3+ny*.4),rim=(1-z)**3;
 d[i]=pixels[j]*light+rim*49;d[i+1]=pixels[j+1]*light+rim*147;d[i+2]=pixels[j+2]*light+rim*255;d[i+3]=255}c.style.opacity=1;ctx.clearRect(0,0,480,480);ctx.putImageData(im,0,0);}
 marks=[];
const selected=GEO.find(g=>g.name===current);
ctx.save();
ctx.beginPath();ctx.arc(240,240,R,0,Math.PI*2);ctx.clip();
if(selected)for(const ring of selected.rings){
 const points=ring.map(([lon,lat])=>project(lon,lat,R));
 if(points.some(p=>p[2]<0))continue;
 ctx.beginPath();for(const [x,y] of points)ctx.lineTo(x,y);ctx.closePath();
 ctx.fillStyle='#16e7c583';ctx.strokeStyle='#ffdf72';ctx.lineWidth=1.5;ctx.shadowColor='#51fffe';ctx.shadowBlur=0;ctx.fill();ctx.shadowBlur=7;ctx.stroke();
}
const pinned=new Set(['France','Japan','South Africa','Australia','Egypt','Kazakhstan','Switzerland','Indonesia',current]);
const center=selected&&project(selected.lon,selected.lat,R);
for(const n of pinned){
 const g=GEO.find(g=>g.name===n);if(!g)continue;
 const [x,y,z]=project(g.lon,g.lat,R);if(z<.12)continue;
 if(n!==current&&center?.[2]>.1){
 ctx.beginPath();ctx.moveTo(x,y);ctx.quadraticCurveTo((x+center[0])/2,(y+center[1])/2-40,center[0],center[1]);ctx.setLineDash([2,5]);ctx.lineWidth=1;ctx.strokeStyle='#ffffffbb';ctx.stroke();ctx.setLineDash([]);
 }
 marks.push({n,x,y});
 ctx.shadowColor='#19fff8';ctx.shadowBlur=10;
 ctx.beginPath();ctx.arc(x,y,10+Math.sin(time*2+x)*1.5,0,Math.PI*2);ctx.strokeStyle='#54e3f6';ctx.stroke();
 ctx.beginPath();ctx.arc(x,y,4.4,0,Math.PI*2);ctx.fillStyle='white';ctx.fill();
 if(n===current){
 const label=preview.querySelector('h2').dataset.flag+' '+n;ctx.font='bold 15px Manrope,Arial';const width=ctx.measureText(label).width+26;
 const left=Math.max(3,Math.min(474-width,x+6));
 ctx.fillStyle='#042636e8';ctx.strokeStyle='white';ctx.beginPath();ctx.roundRect(left,y-14,width,29,16);ctx.fill();ctx.stroke();
 ctx.fillStyle='white';ctx.shadowBlur=0;ctx.fillText(label,left+13,y+5);marks.unshift({n,x:left+width/2,y,width});
 }
}
if(center?.[2]>.1){
 const a=project(17,52,R),b=project(124,46,R);
 if(a[2]>.1&&b[2]>.1){
 const u=reduced?.55:(time*.056+.55)%1, mx=(a[0]+b[0])/2,my=Math.min(a[1],b[1])-31;
 ctx.beginPath();ctx.moveTo(a[0],a[1]);ctx.quadraticCurveTo(mx,my,b[0],b[1]);ctx.setLineDash([3,4]);ctx.strokeStyle='#ffffffcb';ctx.stroke();
 ctx.translate(a[0]*(1-u)+b[0]*u,a[1]*(1-u)**2+2*my*u*(1-u)+b[1]*u*u);
 ctx.rotate(Math.atan2(2*((my-a[1])*(1-u)+(b[1]-my)*u),b[0]-a[0]));ctx.font='38px Arial';ctx.fillStyle='#fff';ctx.shadowBlur=5;ctx.shadowColor='#001c3f';ctx.fillText('✈',-14,10);
 }}
ctx.restore();
}
redraw=()=>dirty=true;
goTo=(lon,lat,k)=>{
 velocity=0;
 if(reduced){rotation=lon;tilt=lat;scale=k;dirty=true;return}
 aim={lon:rotation+((lon-rotation+540)%360+360)%360-180,lat,k};
};
new IntersectionObserver(entries=>visible=entries[0].isIntersecting).observe(c);
let lastDraw=0;
function tick(now){
 requestAnimationFrame(tick);
 const dt=Math.min(.05,(now-last)/1000);last=now;
 if(!visible)return;
 if(!reduced)time+=dt;
 if(aim){
 const f=1-Math.exp(-dt*8);
 rotation+=(aim.lon-rotation)*f;tilt+=(aim.lat-tilt)*f;scale+=(aim.k-scale)*f;
 if(Math.abs(aim.lon-rotation)+Math.abs(aim.lat-tilt)+Math.abs(aim.k-scale)<.001)aim=null;
 dirty=true;
 }else if(!drag&&(rotate||Math.abs(velocity)>.1)){
 rotation+=(rotate?10:velocity)*dt;velocity*=Math.exp(-5*dt);dirty=true;
 }
 if(dirty||(gpu&&!reduced&&now-lastDraw>40)){draw();lastDraw=now;dirty=false}
}
requestAnimationFrame(tick);
const pointers=new Map();
let pinch=0,stamp=0;
c.style.touchAction='none';
c.onpointerdown=e=>{
 if(rotate)$('[data-spin]').click();
 aim=null;velocity=0;stamp=e.timeStamp;
 pointers.set(e.pointerId,[e.clientX,e.clientY]);drag=[e.clientX,e.clientY];moved=pointers.size>1;c.setPointerCapture(e.pointerId);
};
c.onpointermove=e=>{
 if(!pointers.has(e.pointerId)){
 const b=c.getBoundingClientRect(),x=(e.clientX-b.left)*480/b.width,y=(e.clientY-b.top)*480/b.height;
 const point=marks.find(m=>m.width?Math.abs(m.x-x)<m.width/2&&Math.abs(m.y-y)<15:Math.hypot(m.x-x,m.y-y)<16);
 c.style.cursor=point?'pointer':'grab';c.title=point?.n||'Drag to rotate';return;
 }
 pointers.set(e.pointerId,[e.clientX,e.clientY]);
 const dx=e.clientX-drag[0],dy=e.clientY-drag[1];
 if(pointers.size>1){
 const [a,b]=pointers.values(),dist=Math.hypot(a[0]-b[0],a[1]-b[1]);
 if(pinch)scale=Math.min(2.5,Math.max(.7,scale*dist/pinch));
 pinch=dist;moved=true;dirty=true;return;
 }
 if(Math.abs(dx)+Math.abs(dy)>2)moved=true;
 const rate=150/c.getBoundingClientRect().width/scale;
 rotation-=dx*rate;tilt=Math.max(-84,Math.min(84,tilt+dy*rate));
 velocity=reduced?0:Math.max(-160,Math.min(160,-dx*rate*1000/Math.max(12,e.timeStamp-stamp)));
 stamp=e.timeStamp;drag=[e.clientX,e.clientY];dirty=true;
};
c.onpointerup=e=>{
 pointers.delete(e.pointerId);pinch=0;drag=pointers.values().next().value||null;
 if(e.timeStamp-stamp>90)velocity=0;
 if(moved||drag)return;
 let b=c.getBoundingClientRect(),x=(e.clientX-b.left)/b.width*480,y=(e.clientY-b.top)/b.height*480;let m=marks.find(m=>m.width?Math.abs(m.x-x)<m.width/2&&Math.abs(m.y-y)<15:Math.hypot(m.x-x,m.y-y)<16);if(m?.width){preview.querySelector('a').click();return}if(m)focus(m.n);else{let R=210*scale,nx=(x-240)/R,ny=(240-y)/R,q=1-nx*nx-ny*ny;if(q<0)return;let z=Math.sqrt(q),t=tilt*rad,lat=Math.asin(ny*Math.cos(t)+z*Math.sin(t))/rad,lon=((Math.atan2(nx,z*Math.cos(t)-ny*Math.sin(t))/rad+rotation+540)%360)-180;let g=GEO.find(g=>g.rings.some(r=>inside(lon,lat,r)));if(g)focus(g.name)}};c.onwheel=e=>{e.preventDefault();zoom(e.deltaY<0?1.14:.88)};showPreview('India')}
function inside(x,y,r){let b=false;for(let i=0,j=r.length-1;i<r.length;j=i++){let [a,c]=r[i],[d,e]=r[j];if((c>y)!=(e>y)&&x<(d-a)*(y-c)/(e-c)+a)b=!b}return b}

initGlobe();
canvas.onpointercancel=e=>{canvas.onpointerup({pointerId:e.pointerId,clientX:-1000,clientY:-1000})};
for(const g of GEO)$('#names').append(new Option(g.name,g.name));
search.oninput=()=>{
 let term=search.value.trim().toLowerCase();
 if(/^(tokyo|kyoto|osaka|sushi|onsen|fuji|sakura|japan)/.test(term))term='japan';
 if(/^(delhi|mumbai|goa|taj mahal)/.test(term))term='india';
 if(term==='bali')term='indonesia';
 const match=GEO.find(g=>g.name.toLowerCase()===term)||GEO.find(g=>g.name.toLowerCase().startsWith(term));
 if(term&&match)focus(match.name);
 search.setCustomValidity(match?'':'Choose a country from the list.');
};
search.onkeydown=e=>{if(e.key==='Enter'&&search.reportValidity())preview.querySelector('a').click()};
document.querySelectorAll('[data-globe]').forEach(b=>b.onclick=()=>{
 const action=b.dataset.globe, names=[...new Set(["India","Japan","Italy","France","Switzerland","United States",...Object.keys(details)])];
 if(action==='reset'){showPreview('India');goTo(74,26,1.12);search.value='';search.setCustomValidity('')}
 else if(action==='next'||action==='prev')focus(names[(names.indexOf(current)+(action==='next'?1:-1)+names.length)%names.length]);
 else zoom(Number(action));
});
const picked=new URLSearchParams(location.search).get('country');
if(picked)focus(picked);
$('[data-spin]').onclick=e=>{
 rotate=!rotate;e.currentTarget.textContent=rotate?'Ⅱ':'3D';e.currentTarget.setAttribute('aria-pressed',String(rotate));
};
$('[data-globe=reset]').addEventListener('click',()=>{if(rotate)$('[data-spin]').click()});
canvas.onkeydown=e=>{if(e.key==='Enter')preview.querySelector('a').click();if(e.key==='Home')$('[data-globe=reset]').click();if(e.key==='+')zoom(1.15);if(e.key==='-')zoom(.87);if(e.key.startsWith('Arrow')){e.preventDefault();rotation+=({ArrowRight:10,ArrowLeft:-10}[e.key]||0);tilt=Math.max(-80,Math.min(80,tilt+({ArrowUp:10,ArrowDown:-10}[e.key]||0)));redraw()}};
}
