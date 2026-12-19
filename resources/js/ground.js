import * as T from 'three'
import { RoundedBoxGeometry } from 'three/addons/geometries/RoundedBoxGeometry.js'

export function startGround(canvas) {
 const rail=canvas.dataset.ground==='train', host=canvas.parentNode
 const scene=new T.Scene(), camera=new T.PerspectiveCamera(29,2,.1,130)
 const renderer=new T.WebGLRenderer({canvas,antialias:true,alpha:true})
 renderer.setPixelRatio(Math.min(2,devicePixelRatio))
 renderer.toneMapping=T.ACESFilmicToneMapping
 const loader=new T.TextureLoader()
 function surface(name,u=1,v=1){
  const map=loader.load('/images/travel/'+name+'.jpg')
  map.colorSpace=T.SRGBColorSpace;map.anisotropy=8
  map.wrapS=map.wrapT=T.RepeatWrapping;map.repeat.set(u,v)
  return new T.MeshStandardMaterial({map,roughness:.88})
 }
 const glass=surface('pane')
 glass.roughness=.19;glass.metalness=.38
 const pavement=surface(rail?'ballast':'asphalt',1,25)
 const stone=surface('stone',3,3)
 loader.load('/images/travel/sky360.jpg',tex=>{
  tex.mapping=T.EquirectangularReflectionMapping;tex.colorSpace=T.SRGBColorSpace
  scene.environment=tex;scene.environmentIntensity=.72
 })
 const sun=new T.DirectionalLight(0xffd8a0,3)
 sun.position.set(6,8,3)
 scene.add(sun,new T.HemisphereLight(0xc9eaff,0x897662,1.2))
 const paint=(color,metalness=.35,roughness=.29)=>new T.MeshStandardMaterial({color,metalness,roughness})
 const navy=paint(0x05264a),white=paint(0xedf4ff),trim=paint(0xffa443),steel=paint(0x979fac,.82)
 const rubber=paint(0x141821,.05,.8),windowPane=paint(0x09273d,.68,.14)
 const light=new T.MeshBasicMaterial({color:0xfff3cf}),wheels=[]
 const vehicle=new T.Group()
 scene.add(vehicle)
 function part(geo,m,x,y,z,parent=vehicle){
  const obj=new T.Mesh(geo,m)
  obj.position.set(x,y,z);parent.add(obj);return obj
 }
 const box=(w,h,d,m,x,y,z,r=0,parent)=>part(r?new RoundedBoxGeometry(w,h,d,3,r):new T.BoxGeometry(w,h,d),m,x,y,z,parent)
 const sign=document.createElement('canvas')
 sign.width=512;sign.height=128
 const ctx=sign.getContext('2d')
 ctx.font='800 87px sans-serif';ctx.fillStyle='white';ctx.textAlign='center';ctx.fillText('IndiYatra',256,96)
 const branding=new T.MeshBasicMaterial({map:new T.CanvasTexture(sign),transparent:true})
 const count=rail?3:1
 for(let car=0;car<count;car++){
  const z=-car*12.55
  box(2.74,3.04,12,rail?navy:white,0,2,z,.39)
  box(2.7,1.48,11.99,windowPane,0,2.67,z,.24)
  box(2.35,.4,9,steel,0,3.51,z,.16)
  box(2.32,.35,10,rubber,0,.55,z)
  if(car)box(2.4,2.77,.58,rubber,0,2,z+6.26)
  for(const side of [-1,1]){
   // Window posts, polished sills and door outlines follow the coach.
   box(.044,.05,11.55,steel,side*1.402,2.015,z)
   for(const door of [-5.02,4.93]){
    for(const edge of [-.51,.51])box(.03,2.53,.031,steel,side*1.402,1.92,z+door+edge)
    box(.05,.054,.21,steel,side*1.409,1.48,z+door+.29)
   }
   box(.06,1.06,11.45,navy,side*1.36,1.35,z,.025)
   box(.072,.087,11.51,trim,side*1.37,1.9,z)
   box(.07,.046,11.51,steel,side*1.37,.84,z)
   part(new T.PlaneGeometry(2.86,.71),branding,side*1.397,1.38,z).rotation.y=side*Math.PI/2
   for(let i=0;i<11;i++){
    const p=z-5+i
    box(.084,1.19,.956,windowPane,side*1.37,2.65,p,.04)
    part(new T.PlaneGeometry(.914,1.105),glass,side*1.414,2.65,p).rotation.y=side*Math.PI/2
    box(.09,.039,.86,steel,side*1.37,3.18,p)
   }
   for(const dz of [-5.22,-1.7,1.7,5.22]){
    box(.06,.06,.21,light,side*1.414,.86,z+dz)
    box(.045,.49,.016,steel,side*1.39,1.22,z+dz)
   }
   for(const axle of (rail?[-4.8,-3.45,3.45,4.8]:[-4.1,-2.8,3.95])){
    const wheel=new T.Group()
    wheel.position.set(side*1.26,.58,z+axle);vehicle.add(wheel);wheels.push(wheel)
    part(new T.CylinderGeometry(.58,.58,.34,40).rotateZ(Math.PI/2),rubber,0,0,0,wheel)
    part(new T.CylinderGeometry(.342,.342,.37,32).rotateZ(Math.PI/2),steel,0,0,0,wheel)
    part(new T.TorusGeometry(.455,.012,6,40).rotateY(Math.PI/2),steel,side*.176,0,0,wheel)
    part(new T.CylinderGeometry(.13,.13,.425,24).rotateZ(Math.PI/2),steel,0,0,0,wheel)
    for(let j=0;j<6;j++)part(new T.CircleGeometry(.054,8).rotateY(side*Math.PI/2),rubber,side*.19,.24*Math.sin(j*Math.PI/3),.24*Math.cos(j*Math.PI/3),wheel)
   }
  }
 }
 if(rail){
  // Loft the nose along the track, with a continuous curved windshield.
  const rings=[[5.38,1.38,.48,3.51],[5.92,1.38,.48,3.47],[6.34,1.36,.46,3.32],[7.35,1.28,.43,2.48],[7.78,1.22,.43,1.94],[8.23,1.12,.47,1.6],[8.44,.96,.6,1.46],[8.52,.74,.78,1.26],[8.53,0,1,1]]
  const profile=(i,j)=>{
   const [z,w,b,h]=rings[i],a=j*Math.PI/32
   const curve=x=>Math.sign(x)*Math.pow(Math.abs(x),.52)
   return [w*curve(Math.cos(a)),(b+h+(h-b)*curve(Math.sin(a)))/2,z]
  }
  const panels=[navy,white,windowPane,trim]
  const shell=new T.BufferGeometry(),coords=[],indices=[],buckets=panels.map(()=>[])
  rings.forEach((_,i)=>{
   for(let j=0;j<=64;j++){
    coords.push(...profile(i,j))
    if(!i||j===64)continue
    const k=i*65+j
    const windscreen=i>=3&&i<=4&&j>=3&&j<29
    const panel=windscreen?2:j===1||j===30?3:j>31?0:1
    buckets[panel].push(k-65,k-64,k,k-64,k+1,k)
   }
  })
  buckets.forEach((bucket,material)=>{
   shell.addGroup(indices.length,bucket.length,material)
   indices.push(...bucket)
  })
  shell.setAttribute('position',new T.Float32BufferAttribute(coords,3));shell.setIndex(indices);shell.computeVertexNormals()
  part(shell,panels,0,0,0)
  box(1.6,.25,.27,navy,0,1.14,8.47,.11)
  box(.94,.075,.22,trim,0,.84,8.49,.03)
  box(1.68,.21,.38,rubber,0,.56,8.16,.084)
  for(const side of [-1,1]){
   box(.52,.224,.244,navy,.67*side,1.35,8.39,.09)
   box(.044,.043,1.92,steel,side*.04,2.64,7.03).rotation.x=.788
   box(.78,.042,.055,rubber,.49*side,2.42,7.32).rotation.y=side*.11
  }
 }else{
  box(2.57,1.94,.32,windowPane,0,2.43,5.9,.158)
  box(2.5,.68,.34,navy,0,1.06,5.91,.15)
  part(new T.PlaneGeometry(1.6,.4),branding,0,3.07,6.068)
  for(const side of [-1,1]){
   box(.044,.043,1.42,steel,1.626*side,2.98,5.43,.018)
   box(.925,.035,.034,rubber,.57*side,1.72,6.079).rotation.z=side*.19
   box(.43,.039,.045,light,.84*side,.78,6.09,.015)
   for(let k=0;k<4;k++)box(.88,.025,.032,steel,0,1.32-k*.063,6.09)
   box(.49,.132,.03,trim,0,.864,6.09)
   box(.56,.08,.13,navy,1.43*side,3.03,5.94)
   box(.18,.65,.27,navy,1.67*side,2.77,5.94,.08)
  }
 }
 for(const side of [-1,1])box(.47,.14,.19,light,side*(rail?.69:.92),rail?1.33:1.18,rail?8.49:6.08,.065)
 const ground=new T.Group();scene.add(ground)
 box(rail?4.8:7,.32,170,pavement,0,-.19,0,0,ground)
 for(const side of [-1,1]){
  box(.13,.12,170,rail?steel:white,side*(rail?1.26:2.9),.005,0,0,ground)
 }
 const bridge=new T.Group();scene.add(bridge)
 const shape=new T.Shape()
 shape.moveTo(-4,-12);shape.lineTo(-3.35,-12);shape.lineTo(-3.35,-4.25)
 shape.absarc(0,-4.25,3.35,Math.PI,0,true)
 shape.lineTo(3.35,-12);shape.lineTo(4,-12);shape.lineTo(4,-.33);shape.lineTo(-4,-.33);shape.closePath()
 const depth=rail?4.6:6.85
 const arches=new T.ExtrudeGeometry(shape,{depth,bevelEnabled:false})
 stone.map.repeat.set(.34,.34)
 for(let i=-10;i<=10;i++){
  part(arches,stone,-depth/2,0,i*8,bridge).rotation.y=Math.PI/2
  for(const side of [-1,1])for(let k=0;k<4;k++)
   box(.08,.57,.08,steel,side*depth*.49,.23,i*8+k*2,0,bridge)
 }
 for(const side of [-1,1])box(.11,.113,170,steel,side*depth*.49,.48,0,0,ground)
 const markers=new T.InstancedMesh(new T.BoxGeometry(rail?3.47:.145,.08,rail?.26:1.9),rail?rubber:white,rail?162:32)
 const interval=rail?1:5
 for(let i=0;i<markers.count;i++)markers.setMatrixAt(i,new T.Matrix4().makeTranslation(rail?0:-2,.005,i*interval-80))
 scene.add(markers)
 const shade=document.createElement('canvas')
 shade.width=shade.height=256
 const pen=shade.getContext('2d')
 pen.filter='blur(13px)';pen.fillRect(45,23,166,210)
 const shadow=new T.MeshBasicMaterial({map:new T.CanvasTexture(shade),transparent:true,depthWrite:false})
 part(new T.PlaneGeometry(4.95,rail?48:15.7).rotateX(-Math.PI/2),shadow,-.14,.082,rail?-11:0,ground)
 scene.fog=new T.FogExp2(0x9fc3dc,.012)
 let angle=.87,goal=angle,drag=null,t=0,last=0,visible=true
 const reduce=matchMedia('(prefers-reduced-motion: reduce)').matches
 let paused=reduce
 const play=host.querySelector('[data-drive]'),side=host.querySelector('[data-angle]')
 function update(){
  play.querySelector('use').setAttribute('href','/travel-icons.svg#'+(paused?'Play':'Pause'))
  play.setAttribute('aria-label',paused?'Play movement':'Pause movement')
  side.textContent=goal>1.5?'Front view':'Side view'
 }
 play.onclick=()=>{paused=!paused;update()}
 side.onclick=()=>{goal=goal>1.5?.4:Math.PI/2;update()}
 host.querySelector('[data-home-angle]').onclick=()=>{goal=.87;update()}
 canvas.onpointerdown=e=>{canvas.setPointerCapture(e.pointerId);drag=e.clientX}
 canvas.onpointermove=e=>{
  if(drag===null)return
  goal=T.MathUtils.clamp(goal+(e.clientX-drag)*.009,.17,2.85);drag=e.clientX;update()
 }
 canvas.onlostpointercapture=()=>drag=null
 const full=host.querySelector('[data-ground-full]')
 full.onclick=()=>document.fullscreenElement?document.exitFullscreen():host.requestFullscreen()
 document.addEventListener('fullscreenchange',()=>{
  full.setAttribute('aria-label',document.fullscreenElement?'Exit fullscreen':'Fullscreen')
  full.querySelector('use').setAttribute('href','/travel-icons.svg#'+(document.fullscreenElement?'Minimize':'Maximize'))
 })
 update()
 new ResizeObserver(()=>{
  camera.aspect=host.clientWidth/host.clientHeight
  camera.updateProjectionMatrix()
  renderer.setSize(host.clientWidth,host.clientHeight,false)
 }).observe(host)
 new IntersectionObserver(([entry])=>visible=entry.isIntersecting).observe(host)
 renderer.setAnimationLoop(now=>{
  const dt=Math.min(.06,(now-last)/1000);last=now
  if(!visible||document.hidden)return
  if(!paused)t+=dt
  const speed=rail?12:8
  angle+=(goal-angle)*(reduce?1:1-Math.exp(-6*dt))
  bridge.position.z=-(t*speed%8)
  pavement.map.offset.y=-(t*speed*25/170%1)
  markers.position.z=-(t*speed%interval)
  for(const wheel of wheels)wheel.rotation.x=t*speed/.58
  const a=-angle+.09*Math.sin(t*.44),dist=(rail?21:17)*Math.max(1,1.87/camera.aspect)
  camera.position.set(Math.sin(a)*dist,5.65+Math.sin(t*.7)*.22,Math.cos(a)*dist)
  camera.lookAt(0,1.22,rail?-1:0)
  renderer.render(scene,camera)
 })
}
