import * as T from 'three'
import {OrbitControls} from 'three/addons/controls/OrbitControls.js'
import {buildJet,zone} from './jet.js'

const canvas=document.querySelector('[data-plane]'),host=canvas.parentNode
const q=s=>document.querySelector(s)
const renderer=new T.WebGLRenderer({canvas,alpha:true,antialias:true})
renderer.localClippingEnabled=true
renderer.toneMapping=T.ACESFilmicToneMapping
renderer.toneMappingExposure=.94
renderer.shadowMap.enabled=true
renderer.shadowMap.type=T.PCFShadowMap
renderer.setPixelRatio(Math.min(2,devicePixelRatio))
const scene=new T.Scene(),camera=new T.PerspectiveCamera(38,1,.055,400)
const loader=new T.TextureLoader()
const panorama=loader.load('/images/travel/sky360.jpg',tex=>{
 tex.mapping=T.EquirectangularReflectionMapping
 scene.environment=tex
})
scene.environmentIntensity=.56
const clouds=loader.load('/images/travel/cumulus.jpg')
panorama.colorSpace=clouds.colorSpace=T.SRGBColorSpace
panorama.wrapS=T.RepeatWrapping
clouds.wrapS=clouds.wrapT=T.MirroredRepeatWrapping
const atmosphere=new T.Mesh(new T.SphereGeometry(245,48,32),new T.ShaderMaterial({
 side:T.BackSide,depthWrite:false,
 uniforms:{skyMap:{value:panorama},cloudMap:{value:clouds},drift:{value:0}},
 vertexShader:`varying vec3 direction;
 void main(){direction=position;gl_Position=projectionMatrix*modelViewMatrix*vec4(position,1.);}`,
 fragmentShader:`varying vec3 direction;
 uniform sampler2D skyMap,cloudMap;
 uniform float drift;
 void main(){
  vec3 ray=normalize(direction);
  vec2 uv=vec2(.5+atan(ray.z,ray.x)*.159155,.5+asin(ray.y)*.31831);
  vec3 horizon=texture2D(skyMap,uv).rgb;
  vec2 plane=vec2(.5+drift,.5)+ray.xz*vec2(.31,.69)/max(.32,-ray.y);
  vec3 deck=texture2D(cloudMap,plane).rgb;
  gl_FragColor=vec4(mix(horizon,deck,smoothstep(.28,.77,-ray.y)),1.);
  #include <colorspace_fragment>
 }`
}))
atmosphere.renderOrder=-5
scene.add(atmosphere)
const vapour=new T.ShaderMaterial({
 transparent:true,side:T.DoubleSide,depthWrite:false,
 vertexShader:`varying vec2 v;void main(){v=uv;gl_Position=projectionMatrix*modelViewMatrix*vec4(position,1.);}`,
 fragmentShader:`varying vec2 v;void main(){
  float a=(v.y-.5)/(.035+.21*v.x);
  gl_FragColor=vec4(1.,1.,1.,.54*exp(-a*a)*smoothstep(.0,.13,v.x)*(1.-v.x));
 }`
})
for(const side of [-1,1]){
 const trail=new T.Mesh(new T.PlaneGeometry(62,7),vapour)
 trail.position.set(31,-2.48,side*9);trail.rotation.x=-Math.PI/2;scene.add(trail)
}
const key=new T.DirectionalLight(0xffe4bb,2.95)
key.position.set(14,38,-21)
key.castShadow=true
Object.assign(key.shadow.camera,{left:-30,right:30,top:29,bottom:-29,near:1,far:90})
key.shadow.camera.updateProjectionMatrix()
key.shadow.mapSize.set(2048,2048)
key.shadow.bias=-.00013
key.shadow.normalBias=.012
key.shadow.radius=2.2
// Cabin geometry is rigid. Cache the sun shadow across orbit frames.
key.shadow.autoUpdate=false
key.shadow.needsUpdate=true
scene.add(key,new T.HemisphereLight(0xcceaff,0x7398c8,.77))
const inputs=[...document.querySelectorAll('.vrows input')]
const hero=host.classList.contains('hero-jet')
const checkoutSeat=q('[data-flight-seat]')
const readOnly=!inputs.length
if(readOnly){
 for(let row=10;row<=42;row++)for(const col of 'ABCDEFGHJ'){
  const value=row+col
  inputs.push({value,checked:value===(checkoutSeat?checkoutSeat.value:host.dataset.reserved||'20E'),disabled:checkoutSeat?checkoutSeat.querySelector('option[value="'+value+'"]').disabled:['11D','12C','14J'].includes(value)})
 }
}
const jet=buildJet(scene,inputs)
const controls=new OrbitControls(camera,canvas)
controls.enablePan=false;controls.minDistance=1.2;controls.maxDistance=144
controls.maxPolarAngle=Math.PI*.86
const vec=(...a)=>new T.Vector3(...a)
const reduced=matchMedia('(prefers-reduced-motion: reduce)').matches
let paused=reduced,visible=true,mode=0,tween,elapsed=0,last=0,intro=!paused&&!hero
const buttons=[...host.querySelectorAll('[data-view]')]
const current=()=>{const index=inputs.findIndex(e=>e.checked);return index<0?94:index}
const pause=q('[data-pause]')
function toggle(value){
 paused=value
 pause.setAttribute('aria-label',paused?'Play motion':'Pause motion')
 pause.firstElementChild.toggleAttribute('hidden',paused)
 pause.lastElementChild.toggleAttribute('hidden',!paused)
}
toggle(paused)
pause.onclick=()=>{toggle(!paused);if(paused){intro=false;if(tween)tween.duration=0}}
const tip=q('.jet-tip'),classes=q('.jet-classes')
const names=['Economy','Premium Economy','Business']
let section=null,over=-1,manual=false,start
function clearHover(){
 tip.hidden=true
 if(over!==-1){jet.mark();over=-1}
 canvas.style.cursor='grab'
}
const gaze = new T.Vector2(), desiredGaze = new T.Vector2(), look = vec(0,0,0)
let drag
function view(n,duration=1450){
 // Recover the actual look direction before leaving a freely panned aisle.
 if(mode===3&&!tween){
  const direction=camera.getWorldDirection(new T.Vector3())
  controls.target.copy(camera.position).addScaledVector(direction,2)
 }
 const flyby=mode===0&&n===1
 mode=n
 clearHover()
 if(n!==4)section=null
 classes.hidden=n!==1&&n!==4
 classes.querySelectorAll('button').forEach(b=>b.setAttribute('aria-pressed',section===+b.dataset.zone))
 const i=current(),focus=jet.positions[i].clone(),aspect=camera.aspect
 focus.y=-.1
 host.dataset.camera=String(n)
 const inside=n===3,aisle=focus.z<0?-.96:.96
 const rowX=Math.max(-18.8,Math.min(15.45,focus.x+.69))
 const target=inside?vec(rowX-2,.48,aisle):n===4?vec([4.1,-12.36,-18.15][section],0,0):n===2?focus:vec(n===1?0:-1,0,0)
 const offset=[vec(-47,8,-74),vec(0,1,-.016).setLength((host.clientWidth>850?68:79)/Math.min(2,aspect)),vec(-1.36,2.03,focus.z>0?-1.18:1.18),vec(2,.255,.001),vec(.001,1,-.023).setLength(Math.max(16,[39,17,14][section]/aspect))][n]
 jet.ambient.position.set(rowX-1.5,1.28,aisle)
 if(hero&&n===0)offset.set(-24,9,-58)
 // Keep the aircraft at a useful scale in portrait previews. Multiplying
 // the camera offset by 1/aspect pushed it much farther away on phones.
 tween={flyby,start:performance.now(),duration:paused||reduced?0:duration,before:controls.target.clone(),target,cut:jet.clip.constant,startFov:camera.fov,endFov:inside?76:38,end:inside||!n?4:.61}
 // Interpolate bearing independently of distance. A straight line through
 // the pole flips the view when the aircraft moves under the camera.
 const begin=new T.Spherical().setFromVector3(camera.position.clone().sub(controls.target))
 const end=new T.Spherical().setFromVector3(offset)
 const turn=end.theta-begin.theta
 tween.orbit={begin,end,arc:Math.atan2(Math.sin(turn),Math.cos(turn))}
 buttons.forEach((b,i)=>b.setAttribute('aria-pressed',i===(n===4?1:n)))
 q('[data-position]').textContent=inside?'Aisle · Row '+parseInt(inputs[i].value):n===4?names[section]+' · Pick a seat':n===2?(readOnly&&inputs[i].value!==host.dataset.reserved?'Preview · ':'Seat ')+inputs[i].value:n?'Choose your class':'Wide-body · Exterior'
 controls.maxPolarAngle=2.7
 gaze.set(0,0);desiredGaze.set(0,0);drag=null
 controls.enabled=!inside
 controls.enableDamping=false
}
function chooseClass(c){
 intro=false;section=c;view(4,1350)
 const first=inputs.find(o=>zone(o.value)===c&&!o.disabled)
 if(!readOnly&&first){
  const rows=q('.vrows')
  rows.scrollTop+=first.getBoundingClientRect().top-rows.getBoundingClientRect().top-12
 }
}
classes.querySelectorAll('button').forEach(b=>b.onclick=()=>chooseClass(+b.dataset.zone))
buttons.forEach((b,i)=>b.onclick=()=>{intro=false;view(i)})
q('[data-reset]').onclick=()=>{intro=false;view(1)}
if(!readOnly)q('[data-focus-seat]').onclick=()=>{host.scrollIntoView({block:'center'});intro=false;view(2)}
const full=host.querySelector('[data-full]')
full.onclick=async()=>{
 if(document.fullscreenElement)await document.exitFullscreen()
 else if(host.classList.contains('expanded')){host.classList.remove('expanded');resize()}
 else {
  try{await host.requestFullscreen()}
  catch{host.classList.add('expanded');resize()}
 }

}
document.addEventListener('keydown',event=>{
 if(event.key==='Escape'&&host.classList.contains('expanded')){
  host.classList.remove('expanded');resize()
 }
})
document.addEventListener('fullscreenchange',()=>{
 full.firstElementChild.toggleAttribute('hidden',!!document.fullscreenElement)
 full.lastElementChild.toggleAttribute('hidden',!document.fullscreenElement)
})
function resize(){
 camera.aspect=host.clientWidth/host.clientHeight;camera.updateProjectionMatrix()
 renderer.setSize(host.clientWidth,host.clientHeight,false)
 view(mode,350)
}
camera.position.copy(hero?vec(-38,14,-62):vec(-66,10,-70))
resize();new ResizeObserver(resize).observe(host)
new IntersectionObserver(([e])=>visible=e.isIntersecting).observe(host)
controls.addEventListener('start',()=>{
 manual=true;intro=false;tween=null;jet.clip.constant=mode ? .61 : 4
 camera.fov=38;camera.updateProjectionMatrix();jet.ceiling.visible=false
})
canvas.addEventListener('pointerdown',e=>{
 start=[e.clientX,e.clientY]
 if(mode===3&&!tween){
  drag={id:e.pointerId,x:e.clientX,y:e.clientY}
  canvas.setPointerCapture(e.pointerId)
 }
})
canvas.addEventListener('lostpointercapture',()=>drag=null)
canvas.addEventListener('pointermove',e=>{
 if(!drag||drag.id!==e.pointerId)return
 desiredGaze.x+=(e.clientX-drag.x)*4/canvas.clientWidth
 desiredGaze.y=T.MathUtils.clamp(desiredGaze.y+(e.clientY-drag.y)*2/canvas.clientHeight,-1.15,1.15)
 drag.x=e.clientX;drag.y=e.clientY
})
const ray=new T.Raycaster()
// A continuous hit area across each cushion, belt and headrest keeps gaps
// between the upholstery pieces from swallowing taps on smaller screens.
const hitAreas=new T.InstancedMesh(new T.BoxGeometry(.92,1.11,.505),new T.MeshBasicMaterial(),inputs.length)
jet.positions.forEach((p,i)=>hitAreas.setMatrixAt(i,new T.Matrix4().makeTranslation(p.x,p.y+.75,p.z)))
hitAreas.computeBoundingSphere()
function pick(e){
 const r=canvas.getBoundingClientRect()
 ray.setFromCamera(new T.Vector2((e.clientX-r.left)/r.width*2-1,1-(e.clientY-r.top)/r.height*2),camera)
 return ray.intersectObject(hitAreas)[0]?.instanceId
}
canvas.addEventListener('pointerleave',clearHover)
canvas.addEventListener('pointermove',e=>{
 if(e.buttons||tween||![1,2,4].includes(mode)){clearHover();return}
 const index=pick(e)
 if(index===undefined){clearHover();return}
 const input=inputs[index],c=zone(input.value),overview=mode===1
 if(over!==index){
  over=index
  jet.mark(overview?c:index,overview)
  canvas.style.cursor=input.disabled&&!overview?'not-allowed':'pointer'
  tip.hidden=false
  tip.dataset.status=input.disabled&&!overview?'booked':'open'
  tip.querySelector('small').textContent=overview?'Cabin class':names[c]+' · Row '+parseInt(input.value)
  tip.querySelector('strong').textContent=overview?names[c]:'Seat '+input.value
  const count=inputs.filter(o=>!o.disabled&&zone(o.value)===c).length
  const price='₹'+Math.round(Number(host.dataset.priceBase)*(1+c*.5)).toLocaleString('en-IN')
  tip.querySelector('span').textContent=overview?count+' seats available':input.disabled?'Unavailable':input.checked?'Selected':'Available'
  tip.querySelector('b').textContent=host.dataset.priceBase>0&&!checkoutSeat?price:''
 }
 tip.style.left=Math.max(6,Math.min(host.clientWidth-tip.offsetWidth-6,e.offsetX-tip.offsetWidth/2))+'px'
 tip.style.top=(e.offsetY>90?e.offsetY-tip.offsetHeight-12:e.offsetY+15)+'px'
})
canvas.addEventListener('pointerup',e=>{
 if(!mode||mode===3||!start||Math.hypot(e.clientX-start[0],e.clientY-start[1])>5)return
 const input=inputs[pick(e)]
 if(!input)return
 if(mode===1){chooseClass(zone(input.value));return}
 if(input.checked){view(2);return}
 if(input.disabled){q('[data-position]').textContent=checkoutSeat&&!['11D','12C','14J'].includes(input.value)?'Change fare to select '+input.value:input.value+' unavailable';return}
 if(checkoutSeat){
  checkoutSeat.value=input.value
  checkoutSeat.dispatchEvent(new Event('change',{bubbles:true}))
  return
 }
 if(readOnly){
  inputs.forEach(o=>o.checked=o===input)
  jet.mark();view(2)
  q('[data-position]').textContent='Preview · '+input.value
  return
 }
 const fare=q('[name=fare]:checked')
 if(fare&&Number(fare.value)!==zone(input.value)){
  const next=zone(input.value)
  if(!confirm('Switch to '+names[next]+' for ₹'+Math.round(Number(host.dataset.priceBase)*(1+next*.5)).toLocaleString('en-IN')+' per traveller?'))return
  q('[name=fare][value="'+next+'"]').checked=true
 }
 input.checked=true
 input.dispatchEvent(new Event('input',{bubbles:true}))
 input.dispatchEvent(new Event('change',{bubbles:true}))
 const rows=q('.vrows')
 rows.scrollTop+=input.getBoundingClientRect().top-rows.getBoundingClientRect().top-rows.clientHeight/2
})
if(checkoutSeat)checkoutSeat.onchange=()=>{
 intro=false
 host.dataset.reserved=checkoutSeat.value
 inputs.forEach(o=>o.checked=o.value===checkoutSeat.value)
 jet.mark();view(checkoutSeat.value?2:1)
}
if(!readOnly)q('#choice').addEventListener('change',e=>{
 if(e.target.name==='fare'){jet.mark();chooseClass(+e.target.value);return}
 if(e.target.name!=='seat')return
 intro=false;jet.mark();view(2)
})
renderer.setAnimationLoop(time=>{
 const dt=Math.min(.1,(time-last)/1000);last=time
 if(!visible||document.hidden)return
 if(!paused){
  elapsed+=dt
  if(intro&&elapsed>1.18){intro=false;view(readOnly&&host.dataset.reserved?2:1,3150)}
  jet.fans.forEach(o=>o.rotation.x+=dt*12)
  jet.lamps.forEach(o=>o.visible=elapsed%1.5<.21)
  host.style.setProperty('--drift',(50+44*Math.sin(elapsed*.062))+'%')
  if(hero)host.closest('.vpano').style.setProperty('--sky-x',(50+48*Math.sin(elapsed*.07))+'%')
 }
 if(tween){
  const t=tween.duration?T.MathUtils.clamp((time-tween.start)/tween.duration,0,1):1
  const f=t*t*t*(10+t*(-15+6*t))
  const {begin,end,arc}=tween.orbit
  controls.target.lerpVectors(tween.before,tween.target,f)
  const distance=Math.max(.01,begin.radius)*Math.pow(end.radius/Math.max(.01,begin.radius),f)*(tween.flyby?1-.215*Math.sin(Math.PI*f):1)
  const polar=T.MathUtils.lerp(begin.phi,end.phi,f)
  camera.position.setFromSphericalCoords(distance,polar,begin.theta+arc*f).add(controls.target)
  // Clear the headrests during transitions between distant rows.
  camera.position.y+=Math.sin(Math.PI*f)*Math.min(9,tween.before.distanceTo(tween.target)*.42)
  camera.fov=T.MathUtils.lerp(tween.startFov,tween.endFov,f)
  camera.updateProjectionMatrix()
  jet.ceiling.visible=mode===3&&camera.position.y<1.4
  jet.clip.constant=mode===3&&!jet.ceiling.visible ? .61:T.MathUtils.lerp(tween.cut,tween.end,tween.flyby?Math.min(1,f*1.55):f)
  if(t===1){controls.maxPolarAngle=mode===3?1.95:mode?1.4:2.7;tween=null;manual=false;controls.enableDamping=!reduced;controls.dampingFactor=.085}
 }else if(!paused&&!manual&&(mode===0||mode===2)){
  camera.position.sub(controls.target).applyAxisAngle(vec(0,1,0),dt*(mode ? .095 : hero ? .065*Math.cos(elapsed*.38) : .19)).add(controls.target)
 }
 if(mode===3&&!tween){
  if(!paused)camera.position.x=controls.target.x+2+.28*Math.sin(elapsed*.75)
  gaze.lerp(desiredGaze,reduced?1:1-Math.exp(-14*dt))
  look.set(-Math.cos(gaze.x),Math.tan(gaze.y-.12),Math.sin(gaze.x)).add(camera.position)
  camera.lookAt(look)
 }else controls.update()
 atmosphere.visible=!hero||!!document.fullscreenElement||host.classList.contains('expanded')
 atmosphere.position.copy(camera.position)
 atmosphere.material.uniforms.drift.value=.108*Math.sin(elapsed*.17)
 renderer.render(scene,camera)
})
