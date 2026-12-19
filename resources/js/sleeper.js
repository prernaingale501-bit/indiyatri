import * as T from 'three'
import {RoundedBoxGeometry} from 'three/addons/geometries/RoundedBoxGeometry.js'

export function tour(host){
 const canvas=host.querySelector('canvas'), form=host.closest('form')
 const rail=form.dataset.type==='train', levels=rail?'LMU':'LU', bays=rail?3:5
 const camera=new T.PerspectiveCamera(75,1,.025,50),scene=new T.Scene()
 const renderer=new T.WebGLRenderer({canvas,antialias:true})
 renderer.setPixelRatio(Math.min(devicePixelRatio,2))
 renderer.toneMapping=T.ACESFilmicToneMapping
 const loader=new T.TextureLoader(new T.LoadingManager())
 const view=loader.load('/images/travel/'+(rail?'interlaken':'valley')+'.jpg')
 view.colorSpace=T.SRGBColorSpace
 const mat=(color,metalness=.06,roughness=.57)=>new T.MeshStandardMaterial({color,metalness,roughness})
 const steel=mat(0xb6bec7,.82,.22), frame=mat(rail?0x203853:0x4b2617),linen=mat(0xfff4da),wall=mat(0xc9b699),floor=mat(0x313033)
 const light=new T.MeshBasicMaterial({color:0xffeabd}),windowMat=new T.MeshBasicMaterial({map:view})
 // Brushed panels run along the length of the carriage.
 const grain=document.createElement('canvas')
 grain.width=grain.height=256
 const ctx=grain.getContext('2d')
 ctx.fillStyle='#eee';ctx.fillRect(0,0,256,256)
 for(let i=0;i<500;i++){
  ctx.fillStyle='rgba(32,22,12,'+(.045+.065*Math.sin(i*71))+')'
  ctx.fillRect((i*7)%256,(i*91)%256,1,28+(i%109))
 }
 frame.map=new T.CanvasTexture(grain)
 floor.map=frame.map
 const beds=[],ray=new T.Raycaster(),reduced=matchMedia('(prefers-reduced-motion: reduce)').matches
 const textile=document.createElement('canvas');textile.width=textile.height=128
 const brush=textile.getContext('2d')
 brush.fillStyle='#fff';brush.fillRect(0,0,128,128)
 for(let i=0;i<128;i+=2){
  brush.fillStyle='#16152022';brush.fillRect(0,i,128,1);brush.fillRect(i,0,1,128)
 }
 const weave=new T.CanvasTexture(textile)
 weave.wrapS=weave.wrapT=T.RepeatWrapping;weave.repeat.set(3,7)
 function box(x,y,z,w,h,d,m,r=.02){
  const o=new T.Mesh(r?new RoundedBoxGeometry(w,h,d,2,r):new T.BoxGeometry(w,h,d),m)
  o.position.set(x,y,z);scene.add(o);return o
 }
 const len=2.2*bays
 scene.add(new T.HemisphereLight(0xffedd1,0xa0bad8,1.22))
 loader.load('/images/travel/sky360.jpg',t=>{t.mapping=T.EquirectangularReflectionMapping;t.colorSpace=T.SRGBColorSpace;scene.environment=t;scene.environmentIntensity=.44})
 box(0,-.045,-len/2,3,.09,len+2,floor)
 box(0,2.93,-len/2,3,.09,len+2,wall)
 box(0,1.45,-len,3,3,.12,frame)
 box(0,1.4,-len+.08,2.36,1.84,.1,windowMat,.05)
 for(let bay=0;bay<bays;bay++){
  const z=-bay*2.2-1.1
  const lamp=new T.PointLight(0xffce96,3.8,3.55)
  lamp.position.set(0,2.38,z);scene.add(lamp)
  box(0,2.86,z,.45,.06,1.33,light)
  for(const side of [-1,1]){
   const x=side*.938
   box(side*1.45,1.44,z,.08,2.9,2.2,wall)
   box(side*1.4,1.48,z,.06,2.04,1.72,frame,.03)
   box(side*1.36,1.48,z,.04,1.94,1.62,windowMat)
   box(x,1.44,z-1.06,1.02,2.84,.07,frame)
   box(side*.427,1.42,z-.985,.035,2.83,.035,steel)
   for(let step=0;step<7;step++)box(side*.412,.32+step*.303,z-.854,.041,.035,.26,steel)
   for(let l=0;l<levels.length;l++){
    const y=.25+l*(rail?.887:1.3),id=levels[l]+(2*bay+(side<0?1:2))
    const input=form.querySelector('[name=berth][value="'+id+'"]')
    const cover=mat(rail?0x385377:0x85492a)
    cover.map=weave;cover.bumpMap=weave;cover.bumpScale=.00065
    box(x,y,z,.98,.105,2.09,frame)
    box(x,y+.14,z,.94,.175,2.04,linen,.075)
    box(x,y+.29,z-.75,.74,.166,.44,linen,.078).rotation.x=.135
    const quilt=box(x,y+.19,z+.26,.96,.119,1.52,cover,.055)
    const edge=box(side*.446,y,z,.018,.025,2.04,light.clone())
    const front=box(x,y,z+1.044,.98,.028,.018,edge.material)
    for(const sideEdge of [-1,1]){
     box(x+sideEdge*.439,y+.251,z+.27,.007,.006,1.45,linen)
    }
    // Pillow piping, folded cuff and berth reading light.
    box(x,y+.311,z-.524,.672,.012,.014,wall)
    box(x,y+.26,z-.305,.935,.02,.009,wall)
    box(x,y+.258,z-.38,.936,.024,.082,linen)
    box(x,y+.669,z-1.022,.48,.085,.044,steel)
    box(x,y+.667,z-1.001,.41,.046,.03,light)
    for(const obj of [quilt,edge,front])obj.userData.input=input
    beds.push(quilt,edge,front)
   }
  }
 }
 const goal=new T.Vector3(),look=new T.Vector3(),target=new T.Vector3()
 function focus(overview=false){
  const id=form.elements.berth.value, bay=Math.floor((+id.slice(1)-1)/2)
  const y=.51+levels.indexOf(id[0])*(rail?.887:1.3)
  goal.set(0,overview?1.43:y+.27,overview?.81:.68-2.2*bay)
  target.set(overview?0:+id.slice(1)%2?-.81:.81,overview?1.26:y,overview?-5:-1.1-2.2*bay)
  for(const obj of beds){
   const el=obj.userData.input
   const color=el.disabled?0xc14848:el.checked?0x03e4d8:0xffdb9b
   if(obj.material.emissive)obj.material.emissive.setHex(el.checked?0x00494a:0)
   else obj.material.color.setHex(color)
  }
  host.querySelector('output').textContent=overview?'Aisle · Select a berth':id+' · '+({U:'Upper',M:'Middle',L:'Lower'})[id[0]]
  animate()
 }
 let frameId
 function animate(){
  if(frameId||host.hidden)return
  frameId=requestAnimationFrame(()=>{
   frameId=null
   const a=reduced?1:.095
   camera.position.lerp(goal,a);look.lerp(target,a);camera.lookAt(look)
   renderer.render(scene,camera)
   if(camera.position.distanceTo(goal)+look.distanceTo(target)>.001)animate()
  })
 }
 loader.manager.onLoad=animate
 new ResizeObserver(()=>{
  if(!canvas.clientWidth)return
  camera.aspect=canvas.clientWidth/canvas.clientHeight;camera.updateProjectionMatrix()
  renderer.setSize(canvas.clientWidth,canvas.clientHeight,false);animate()
 }).observe(canvas)
 canvas.onclick=e=>{
  ray.setFromCamera(new T.Vector2(2*e.offsetX/canvas.clientWidth-1,1-2*e.offsetY/canvas.clientHeight),camera)
  const hit=ray.intersectObjects(beds,false)[0]
  if(hit&&!hit.object.userData.input.disabled){hit.object.userData.input.click();focus()}
 }
 form.addEventListener('change',()=>focus())
 host.querySelector('[data-aisle]').onclick=()=>focus(true)
 host.querySelector('[data-sleep-focus]').onclick=()=>focus()
 camera.position.set(0,1.55,.84);look.set(0,1.45,-3);focus(true)
 return ()=>focus(true)
}
