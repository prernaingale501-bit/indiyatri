import {mergeGeometries} from 'three/addons/utils/BufferGeometryUtils.js';
import {relief,landmarks,garden} from './terrain.js';
import * as T from 'three';
import {SVGRenderer} from 'three/addons/renderers/SVGRenderer.js';
import {OrbitControls} from 'three/addons/controls/OrbitControls.js';

export function mount(canvas,name,reduce,embedded=false,data=null){
 const scene=new T.Scene(),model=new T.Group(),camera=new T.PerspectiveCamera(35,1,.01,150);
 scene.add(model);
 let renderer;
 const context=canvas.getContext('webgl2',{antialias:true,alpha:true});
 if(context)renderer=new T.WebGLRenderer({canvas,context,alpha:true,antialias:true});
 else{
 renderer=new SVGRenderer();
 renderer.setClearColor(new T.Color(0x173450));
 renderer.domElement.tabIndex=0;
 canvas.replaceWith(renderer.domElement);
 }
 const surface=renderer.domElement;
 const light=new T.DirectionalLight(0xfff3dd,2.7);light.position.set(4,6,4);
 const rim=new T.DirectionalLight(0x99dbff,2);rim.position.set(-3,4,-2);
 scene.add(light,rim,new T.HemisphereLight(0xeaf8ff,0x946145,1.65));
 function mesh(geometry,color,x,y,z){
 const m=new T.Mesh(geometry,new T.MeshStandardMaterial({color,roughness:.48,metalness:.15,side:T.DoubleSide}));
 m.position.set(x,y,z);model.add(m);return m;
 }
 const box=(x,y,z,w,h,d,color)=>mesh(new T.BoxGeometry(w,h,d),color,x,y,z);
 const drum=(x,y,z,a,b,h,c,n=32)=>mesh(new T.CylinderGeometry(a,b,h,n),c,x,y,z);
 const gold=0xf7ac39,red=0xaf2516,ink=0x152237,cream=0xfff0cb;
 const cityPositions={}
 const country=['France','Switzerland','India','Indonesia'].includes(name);
 if(country){
 const entry=window.GEO.find(c=>c.name===name);
 const locations={
 India:{Delhi:[77.2,28.6],Agra:[78,27.2],Jaipur:[75.8,26.9],Mumbai:[72.9,19.1],Kochi:[76.3,10]},
 France:{Paris:[2.35,48.85],Provence:[5.45,43.55],'Loire Valley':[.68,47.4],'French Riviera':[7.26,43.7],'French Alps':[6.4,45.8]},
 Switzerland:{Zurich:[8.54,47.37],Lucerne:[8.3,47.05],Interlaken:[7.86,46.69],Zermatt:[7.75,46.02]},
 Indonesia:{Bali:[115.2,-8.5],Jakarta:[106.8,-6.2],Yogyakarta:[110.4,-7.8],Lombok:[116.3,-8.6],Komodo:[119.5,-8.57]}
 }
 const rings=entry.rings.filter(r=>name!=='France'||r[0][0]>-7&&r[0][0]<11&&r[0][1]>40);
 const texture=new T.TextureLoader().load('/images/travel/earth8k.jpg',()=>{dirty=true});
 texture.colorSpace=T.SRGBColorSpace;
 const bounds=new T.Box2().setFromPoints(rings.flat().map(([x,y])=>new T.Vector2(x,y)));
 const scale=12/Math.max(...bounds.getSize(new T.Vector2()).toArray());
 for(const [city,[x,y]] of Object.entries(locations[name]))cityPositions[city]=[(x-entry.lon)*scale,.54,(entry.lat-y)*scale]
 for(const ring of rings){
 const points=ring.map(([x,y])=>new T.Vector2((x-entry.lon)*scale,(y-entry.lat)*scale));
 const geo=new T.ExtrudeGeometry(new T.Shape(points),{depth:.5,bevelEnabled:false});
 const {position,uv}=geo.attributes;
 for(let i=0;i<position.count;i++)uv.setXY(i,(position.getX(i)/scale+entry.lon+180)/360,(position.getY(i)/scale+entry.lat+90)/180);
 const island=new T.Mesh(geo,[new T.MeshStandardMaterial({map:texture,color:0xfaffd6}),new T.MeshStandardMaterial({color:0x006978})]);
 island.rotation.x=-Math.PI/2;model.add(island);
 model.add(new T.LineLoop(new T.BufferGeometry().setFromPoints(points.map(p=>new T.Vector3(p.x,.52,-p.y))),new T.LineBasicMaterial({color:0xffde40})));
 }
 }else if(name==='Japan'||name==='Island'){
 const island=name==='Island';
 const rings=window.GEO.find(c=>c.name==='Japan').rings;
 const land=island?[Array.from({length:80},(_,i)=>{const a=i*Math.PI/40;return [137+Math.cos(a)*6,37+Math.sin(a)*5]})]:rings;
 let seed=402;
 function random(){seed=(seed*16807)%2147483647;return seed/2147483647}
 function tree(x,z,scale,blossom){
 drum(x,.42+scale*.4,z,.045,.065,.72*scale,0x814924,5);
 if(blossom)mesh(new T.IcosahedronGeometry(scale*.46,0),random()>.5?0xf899c0:0xffced7,x,.5+scale*.78,z);
 else drum(x,.65+scale*.55,z,.01,.32*scale,scale,[0x357138,0x92b139,0x236c49][Math.floor(random()*3)],6);
 }
 const detailed=!!context&&(island||data);
 if(detailed){
 renderer.shadowMap.enabled=true;renderer.shadowMap.type=T.PCFSoftShadowMap;
 light.position.set(-9,17,6);light.castShadow=true;
 Object.assign(light.shadow.camera,{left:-12,right:12,top:12,bottom:-12,near:.1,far:45});
 light.shadow.mapSize.set(1024,1024);light.shadow.bias=-.00015;light.shadow.normalBias=.025;
 light.intensity=3.05;rim.intensity=1.05;
 }
 if(data&&context&&!island)relief(model,data,random,!!canvas.closest('.v5,.v6'));
 else if(detailed&&island)garden(model,random);
 else for(const ring of land){
 const pts=ring.map(([lon,lat])=>new T.Vector2((lon-137)*1.16,(lat-37)*.95));
 const path=new T.Shape(pts);
 const terrain=mesh(new T.ExtrudeGeometry(path,{depth:.42,bevelSegments:2,bevelSize:.055,bevelThickness:.06}),0x60a342,0,0,0);
 terrain.rotation.x=-Math.PI/2;
 if(context){
 const pos=terrain.geometry.getAttribute('position'),colors=[];
 for(let i=0;i<pos.count;i++){
 const top=pos.getZ(i)>.39;
 const color=new T.Color(top?0x81bb42:0x18646e);
 color.multiplyScalar(.68+random()*.55);
 colors.push(color.r,color.g,color.b);
 }
 terrain.geometry.setAttribute('color',new T.Float32BufferAttribute(colors,3));
 terrain.material.vertexColors=true;terrain.material.color.set(0xffffff);
 }
 const outline=new T.BufferGeometry().setFromPoints(pts.map(p=>new T.Vector3(p.x,.49,-p.y)));
 model.add(new T.LineLoop(outline,new T.LineBasicMaterial({color:0xffdb75})));
 for(const [a,b,c] of T.ShapeUtils.triangulateShape(pts,[])){
 const area=Math.abs(new T.Triangle(...[a,b,c].map(i=>new T.Vector3(pts[i].x,pts[i].y,0))).getArea());
 for(let i=0;i<Math.round(area*(context?(island?1.7:4.8):.25));i++){
 let u=random(),v=random();if(u+v>1){u=1-u;v=1-v}
 const p=pts[a].clone().multiplyScalar(1-u-v).addScaledVector(pts[b],u).addScaledVector(pts[c],v);
 if(!island||Math.abs(p.y)>.9)tree(p.x,-p.y,.24+random()*.58,random()<.28);
 }
 }
 }
 if(island){
 drum(0,-.16,0,7.13,7.27,.4,0x254f64,80);drum(0,.02,0,7.11,7.13,.14,0xd2ad74,80);
 drum(0,.11,0,7,7,.12,0x047c8e,80);
 }
 const fx=island?-1.28:1.6,fz=island?-2.3:1.35;
 const volcano=new T.CylinderGeometry(.23,1.9,2.18,96,32,true);
 const pos=volcano.attributes.position,colors=[];
 for(let i=0;i<pos.count;i++){
 const t=(pos.getY(i)+1.09)/2.18,theta=Math.atan2(pos.getZ(i),pos.getX(i));
 const ridge=Math.cos(31*theta)+.7*Math.sin(14*theta)+.4*Math.sin(52*theta);
 const k=1-.99*t*(1-t)+ridge*.04+random()*.04;
 pos.setX(i,pos.getX(i)*k);pos.setZ(i,pos.getZ(i)*k);
 const snow=t>.64+.07*Math.sin(8*theta)+.075*ridge+.1*random();
 const tint=new T.Color(snow?0xf4faff:t<.22?0x3e6a35:0x365887);
 tint.multiplyScalar(.86+random()*.24);colors.push(tint.r,tint.g,tint.b);
 }
 volcano.computeVertexNormals();volcano.setAttribute('color',new T.Float32BufferAttribute(colors,3));
 const fuji=mesh(volcano,0xffffff,fx,island?1.92:1.43,fz);fuji.material.vertexColors=true;
 fuji.scale.setScalar(island?1.46:.86);fuji.castShadow=true;
 drum(fx,fuji.position.y+1.09*fuji.scale.y,fz,.225*fuji.scale.x,.225*fuji.scale.x,.024,cream);
 if(detailed)landmarks(model,island,random);
 else {
 const px=island?3.25:-1.4,pz=island?-.2:1.62;
 for(let i=0;i<5;i++){
 const r=1-i*.095;
 box(px,.72+i*.61,pz,r,.47,r,red);
 box(px,.76+i*.61,pz,r+.02,.16,r+.02,cream);
 drum(px,.99+i*.61,pz,.45*r,1.18*r,.26,ink,4).rotation.y=.7854;
 }
 drum(px,3.93,pz,.015,.06,1,gold);
 const tx=island?-3.3:-5.3,tz=island?1.2:2.7;
 for(const sign of [-1,1])drum(tx+sign*.58,1.23,tz,.085,.1,1.8,red,8);
 box(tx,1.79,tz,1.9,.13,.19,red);box(tx,2.08,tz,2.17,.18,.21,red);box(tx,2.23,tz,2.33,.13,.24,ink);
 if(!island){
 drum(-5.48,.4,5.13,.55,.62,.36,0x7cb950,12);
 for(const [x,z] of [[3.35,1.27],[3.68,1.04],[2.95,1.13]])box(x,1.23,z,.26,1+random(),.24,cream);
 drum(3.09,2,1.2,.03,.34,3.3,red,6);
 }
 }
 model.rotation.y=island?-.12:.04;
 }else if(name==='Pagoda'){
 drum(0,0,0,2.2,2.3,.22,cream);
 for(let i=0;i<5;i++){
 const s=1.8-i*.16,y=i*.96;
 box(0,y+.48,0,s,.82,s,cream);
 for(const x of [-1,1])for(const z of [-1,1])box(x*s/2,y+.5,z*s/2,.12,1,.12,red);
 for(let j=0;j<3;j++)box(0,y+.17+j*.29,0,s+.27,.08,s+.27,red);
 drum(0,y+.94,0,.47*s,1.25*s,.34,ink,4).rotation.y=Math.PI/4;
 drum(0,y+.78,0,1.25*s,1.28*s,.06,gold,4).rotation.y=Math.PI/4;
 }
 drum(0,5.42,0,.015,.13,1.35,gold);
 }else if(name==='Samurai Armor'){
 drum(0,0,0,2,2.1,.24,0x4b3021);
 drum(0,.12,0,2,2,.034,gold);
 drum(0,2.86,0,.45,1.17,.47,red);
 mesh(new T.SphereGeometry(.74,28,14),ink,0,3.73,0);
 for(let i=0;i<5;i++){
 drum(0,3.51-i*.15,0,.87+i*.041,.94+i*.041,.17,ink,20).scale.z=.67;
 drum(0,3.42-i*.15,0,.94+i*.041,.94+i*.041,.018,red,20).scale.z=.67;
 }
 for(const side of [-1,1]){
 box(side*.28,3.36,.69,.29,.057,.03,cream).rotation.z=.24*side;
 box(side*.42,2.29,.82,.13,1.17,.075,red).rotation.z=-.13*side;
 box(side*.62,2.68,.44,.29,.89,.23,ink).rotation.z=-.46*side;
 for(let j=0;j<6;j++){
 const eye=mesh(new T.SphereGeometry(.044,8,6),gold,side*.45,1.84+j*.156,.877);
 eye.position.x+=side*(j-3)*.022;
 }
 for(let i=0;i<6;i++){
 const x=side*(.22+i*.137);
 box(x,4.06+i*i*.022,.73,.165,.22+.025*i,.08,gold).rotation.z=side*i*.16;
 }
 }
 mesh(new T.TorusGeometry(.19,.046,8,24),gold,0,2.25,.89);
 drum(0,3.2,.78,.04,.125,.21,0x703728,5);
 for(let i=0;i<11;i++){
 const w=i<4?1.4-.12*i:.91+.046*(i-4);
 drum(0,.28+i*.23,0,w-.065,w,.235,i%3===0?red:ink,12).scale.z=.72;
 drum(0,.18+i*.23,0,w,w+.02,.036,gold,12).scale.z=.72;
 }
 for(const sign of [-1,1]){
 for(let i=0;i<7;i++){
 box(sign*(1.23+i*.072),2.77-i*.25,0,.67,.24,1.22,i%2?red:ink).rotation.z=-sign*.26;
 box(sign*(1.23+i*.072),2.86-i*.25,.63,.68,.035,.05,gold).rotation.z=-sign*.26;
 }
 box(sign*.31,3.37,.57,.35,.09,.08,gold).rotation.z=sign*.21;
 for(let j=0;j<2;j++)box(sign*(1.24+j*.18),2.07,.68,.06,1.51,.065,0xb52513).rotation.z=sign*.28;
 }
 drum(0,3.3,0,.78,.49,1.2,ink,12).scale.z=.86;
 drum(0,3.78,0,.52,1.15,.46,ink,16);
 drum(0,3.58,0,1.1,1.15,.08,gold);
 mesh(new T.SphereGeometry(.26,16,12),gold,0,3.96,.68);
 }else if(name==='Kimono'){
 drum(0,1.55,0,.72,1.17,3.1,red,12).scale.z=.56;
 for(const sign of [-1,1]){
 box(sign*1.29,2.08,0,1.3,1.92,.54,red);
 box(sign*.29,2.61,.42,.16,1.25,.1,cream).rotation.z=-sign*.56;
 for(let i=0;i<4;i++)box(sign*1.29,1.18+.1*i,0,1.31,.03,.56,gold);
 }
 box(0,1.85,0,1.85,.45,1,gold);
 box(0,1.88,-.72,1.3,.75,.45,ink);
 }else if(name==='Origami'){
 const vertex=(...points)=>new T.BufferGeometry().setFromPoints(points.map(p=>new T.Vector3(...p)));
 for(const sign of [-1,1]){
 mesh(vertex([0,0,1],[sign*3,1.8,0],[0,.6,-1]),red,0,0,0);
 mesh(vertex([0,0,1],[sign*3,1.8,0],[sign*.72,-.5,0]),0xf79684,0,0,0);
 mesh(vertex([0,0,1],[sign*.72,-.5,0],[0,.6,-1]),cream,0,0,0);
 }
 mesh(vertex([0,.6,-1],[0,.15,0],[0,2,-2.1]),red,0,0,0);
 mesh(vertex([0,0,1],[0,.4,0],[0,2.1,1.35]),red,0,0,0);
 mesh(vertex([0,1.7,1.1],[0,2.1,1.35],[0,1.7,2]),cream,0,0,0);
 model.rotation.y=.75;
 }else{
 drum(0,0,0,2.3,2.35,.15,ink);
 mesh(new T.LatheGeometry([[0,0],[.8,0],[1,.4],[1.2,1.2],[1.1,1.22],[.87,.5],[0,.35]].map(p=>new T.Vector2(...p)),32),cream,-.7,.1,0);
 drum(-.7,.91,0,.96,.94,.02,0x718538);
 drum(1.16,.68,0,.18,.18,1.25,gold);
 for(let i=0;i<18;i++)drum(1.16+.21*Math.sin(i*.349),1.65,.21*Math.cos(i*.349),.018,.025,.86,cream,6);
 }
 // Batch static architecture by material. The camera moves, so the light's shadow map stays valid.
 if(context&&['Japan','Island'].includes(name)){
 const batches=new Map();
 for(const child of model.children){
 if(!child.isMesh||child.isInstancedMesh||!child.geometry.index||child.geometry.attributes.color)continue;
 const list=batches.get(child.material)||[];list.push(child);batches.set(child.material,list);
 }
 for(const [material,list] of batches){
 if(list.length<3)continue;
 const geometry=mergeGeometries(list.map(m=>{m.updateMatrix();return m.geometry.applyMatrix4(m.matrix)}));
 if(!geometry)continue;
 const merged=new T.Mesh(geometry,material);
 merged.castShadow=merged.receiveShadow=true;
 for(const m of list){model.remove(m);m.geometry.dispose()}
 model.add(merged);
 }
 renderer.shadowMap.autoUpdate=false;renderer.shadowMap.needsUpdate=true;
 }
 model.updateMatrixWorld();
 const bounds=new T.Box3().setFromObject(model),radius=bounds.getSize(new T.Vector3()).length()/2;
 model.position.sub(bounds.getCenter(new T.Vector3()));
 const landscape=country||['Japan','Island'].includes(name);
 const controls=new OrbitControls(camera,surface);
 controls.enableDamping=!reduce;controls.dampingFactor=.115;
 if(landscape){controls.minPolarAngle=.12;controls.maxPolarAngle=Math.PI/2-.095}
 let zoomGoal=0;
 controls.addEventListener('start',()=>{zoomGoal=0;controls.autoRotate=false});
 controls.enablePan=false;controls.minDistance=radius*.95;controls.maxDistance=radius*8;
 controls.autoRotate=!reduce&&!embedded;controls.autoRotateSpeed=.9;
 const host=surface.parentNode;
 function fit(){
 const width=host.clientWidth,height=embedded?host.clientHeight:Math.min(innerHeight*.55,440);
 if(!width||!height)return;
 renderer.setPixelRatio?.(Math.min(devicePixelRatio,2));
 renderer.setSize(width,height);camera.aspect=width/height;
 const size=bounds.getSize(new T.Vector3());
 const angle=country?1.05:name==='Japan'?.84:landscape?.59:.13;
 const extent=landscape?Math.max(size.x/camera.aspect,size.z*Math.sin(angle)+size.y*.65):Math.max(size.x/camera.aspect,size.y);
 const distance=extent*(name==='Japan'?1.61:landscape?1.78:1.95);
 if(landscape&&embedded)camera.setViewOffset(width,height,0,height*(name==='Japan'?.115:.065),width,height);
 camera.position.set(0,distance*Math.sin(angle),distance*Math.cos(angle));
 camera.updateProjectionMatrix();controls.update();controls.saveState();
 }
 fit();
 const observer=new ResizeObserver(()=>{fit();dirty=true});observer.observe(host);
 surface.onkeydown=e=>{
 if(e.key==='+'||e.key==='=')host.zoomModel(1.2);
 if(e.key==='-')host.zoomModel(.83);
 if(e.key==='Home')host.zoomModel(1);
 if(e.key.startsWith('Arrow')){
 e.preventDefault();
 const spherical=new T.Spherical().setFromVector3(camera.position);
 spherical.theta+=e.key==='ArrowRight'?.15:e.key==='ArrowLeft'?-.15:0;
 spherical.phi+=e.key==='ArrowUp'?-.12:e.key==='ArrowDown'?.12:0;
 camera.position.setFromSpherical(spherical);controls.update();dirty=true;
 }
 };
 const markers=landscape&&embedded?[...host.parentNode.querySelectorAll('.pins button, .vpin')]:[];
 const anchors=country?cityPositions:name==='Island'?{'Tokyo':[3.25,3,-.2],'Mount Fuji':[-1.28,3.5,-2.3],Kyoto:[-3.3,2,1.2],Osaka:[.7,.55,3]}:{Hokkaido:[6,.52,-5.7],Kyoto:[-1.4,2,1.62],Osaka:[-2,.5,2.2],Tokyo:[3.1,1.3,1.25],Okinawa:[-5.48,.65,5.13],'Mount Fuji':[1.6,2.65,1.35]};
 const connections=markers.map(marker=>{
 const line=document.createElement('i');line.className='guide';marker.parentNode.prepend(line);
 return {marker,line,position:new T.Vector3(...anchors[marker.dataset.info])};
 });
 function guides(){
 if(innerWidth<760&&!host.closest(".vscene"))return;
 for(const {marker,line,position} of connections){
 const p=position.clone().applyMatrix4(model.matrixWorld).project(camera);
 const x=host.offsetLeft+(p.x+1)*host.clientWidth/2,y=host.offsetTop+(1-p.y)*host.clientHeight/2;
 const dx=marker.offsetLeft+marker.offsetWidth/2-x,dy=marker.offsetTop+marker.offsetHeight/2-y;
 line.hidden=x<host.offsetLeft||x>host.offsetLeft+host.clientWidth||y<host.offsetTop||y>host.offsetTop+host.clientHeight;
 Object.assign(line.style,{left:x+'px',top:y+'px',width:Math.hypot(dx,dy)+'px',transform:'rotate('+Math.atan2(dy,dx)+'rad)'});
 }
 }
 let frame,last=0,dirty=true,visible=true;
 const visibility=new IntersectionObserver(entries=>visible=entries[0].isIntersecting);
 visibility.observe(host);
 controls.addEventListener('change',()=>dirty=true);
 host.zoomModel=factor=>{
 if(factor===1){zoomGoal=0;controls.autoRotate=false;controls.reset()}
 else zoomGoal=T.MathUtils.clamp((zoomGoal||camera.position.length())/factor,controls.minDistance,controls.maxDistance);
 dirty=true;
 };
 host.spinModel=()=>{controls.autoRotate=!controls.autoRotate;dirty=true;return controls.autoRotate};
 const pointer=new T.Vector2(),ray=new T.Raycaster();
 let press=null;
 surface.addEventListener('pointerdown',e=>press=e.isPrimary?[e.clientX,e.clientY]:null);
 surface.addEventListener('pointerup',e=>{
 if(!press||!landscape||Math.hypot(e.clientX-press[0],e.clientY-press[1])>5)return;
 const rect=surface.getBoundingClientRect();
 pointer.set(2*(e.clientX-rect.left)/rect.width-1,1-2*(e.clientY-rect.top)/rect.height);
 ray.setFromCamera(pointer,camera);
 const hit=ray.intersectObjects(model.children.filter(o=>o.isMesh),false)[0];
 if(!hit)return;
 const p=model.worldToLocal(hit.point.clone());
 const dist=k=>Math.hypot(p.x-anchors[k][0],p.z-anchors[k][2]);
 let closest=Object.keys(anchors).sort((a,b)=>dist(a)-dist(b))[0];
 if(name==='Japan'&&p.x< -4&&p.z<4)closest='Hiroshima';
 if(!embedded)controls.autoRotate=false;
 host.dispatchEvent(new CustomEvent('landmark',{detail:closest}));
 });
 if(landscape&&embedded){
 const highlight=name=>markers.forEach(m=>m.classList.toggle('pointed',m.dataset.info===name));
 surface.addEventListener('pointermove',event=>{
 if(event.buttons||event.pointerType!=='mouse')return;
 const rect=surface.getBoundingClientRect();
 let nearest=null,limit=48;
 for(const {marker,position} of connections){
 const p=position.clone().applyMatrix4(model.matrixWorld).project(camera);
 const dx=(p.x+1)*rect.width*.5+rect.left-event.clientX;
 const dy=(1-p.y)*rect.height*.5+rect.top-event.clientY;
 const distance=Math.hypot(dx,dy);
 if(distance<limit){nearest=marker.dataset.info;limit=distance}
 }
 highlight(nearest);surface.style.cursor=nearest?'pointer':'grab';
 });
 surface.onpointerleave=()=>highlight(null);
 }
 surface.ondblclick=()=>host.zoomModel(1);
 function loop(t){frame=requestAnimationFrame(loop);if(!visible||t-last<(context?12:48))return;if(zoomGoal){
 const distance=T.MathUtils.damp(camera.position.length(),zoomGoal,13,Math.min(.1,(t-last)/1000));
 camera.position.setLength(reduce?zoomGoal:distance);
 if(reduce||Math.abs(distance-zoomGoal)<.01)zoomGoal=0;
 dirty=true;
 }
 if(model.userData.time&&!reduce&&t-model.userData.time.value*1000>32){model.userData.time.value=t*.001;dirty=true}
 controls.update(Math.min(.1,(t-last)/1000));last=t;if(dirty||controls.autoRotate){renderer.render(scene,camera);guides();dirty=false;if(!context&&embedded)surface.style.background="transparent"}}
 loop(0);
 return ()=>{cancelAnimationFrame(frame);observer.disconnect();visibility.disconnect();controls.dispose();model.children.forEach(m=>{m.geometry.dispose();[m.material].flat().forEach(material=>material.dispose())});renderer.dispose?.();renderer.forceContextLoss?.()};
}
