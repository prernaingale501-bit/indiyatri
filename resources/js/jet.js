import * as T from 'three'
import {RoundedBoxGeometry} from 'three/addons/geometries/RoundedBoxGeometry.js'

// Longitudinal stations in metres. The forward end is at negative X.
export const zone=value=>parseInt(value)<14?2:parseInt(value)<20?1:0
export function buildJet(scene,inputs){
 const paint=(color,metalness=.14,roughness=.37)=>new T.MeshStandardMaterial({color,metalness,roughness,side:T.DoubleSide})
 const pearl=paint(0xf4f7ff), alloy=paint(0xbecbd3,.68), navy=paint(0x052740), teal=paint(0x00899a), dark=paint(0x121e29)
 function mesh(g,m,x=0,y=0,z=0,parent=scene){
  const o=new T.Mesh(g,m);o.position.set(x,y,z);parent.add(o);return o
 }
 function loft(stations,m){
  const vertices=[],indices=[],uv=[],segments=80
  stations.forEach(([x,r,y=0],i)=>{
   for(let j=0;j<=segments;j++){
    const a=j*Math.PI*2/segments,k=vertices.length/3
    vertices.push(x,y-r*Math.cos(a),r*Math.sin(a));uv.push((x+30)/60,j/segments)
    if(i&&j) indices.push(k-segments-2,k-1,k,k-segments-2,k,k-segments-1)
   }
  })
  const g=new T.BufferGeometry()
  g.setAttribute('position',new T.Float32BufferAttribute(vertices,3))
  g.setAttribute('uv',new T.Float32BufferAttribute(uv,2))
  g.setIndex(indices);g.computeVertexNormals()
  return mesh(g,m)
 }
 const skin=document.createElement('canvas');skin.width=4096;skin.height=1024
 const ctx=skin.getContext('2d')
 ctx.fillStyle='#fafcff';ctx.fillRect(0,0,4096,1024)
 for(const sign of [1,-1]){
  ctx.save();if(sign<0){ctx.translate(0,1024);ctx.scale(1,-1)}
  ctx.fillStyle='#00667a';ctx.beginPath();ctx.moveTo(0,818);ctx.bezierCurveTo(2900,845,3330,897,3970,510);ctx.lineTo(4096,510);ctx.lineTo(4096,1024);ctx.lineTo(0,1024);ctx.fill()
  ctx.strokeStyle='#22ced0';ctx.lineWidth=10;ctx.stroke()
  ctx.fillStyle='#102942'
  for(let i=0;i<52;i++){
   const x=511+i*49
   if([0,14,34,51].includes(i)){ctx.strokeStyle='#7491aa';ctx.lineWidth=2;ctx.beginPath();ctx.roundRect(x-17,718,55,99,8);ctx.stroke();continue}
   ctx.beginPath();ctx.roundRect(x,749,21,32,10);ctx.fill()
  }
  for(let j=0;j<4;j++){
   ctx.beginPath();ctx.moveTo(147+j*58,650+j*13);ctx.lineTo(200+j*58,667+j*13);ctx.lineTo(238+j*58,703+j*9);ctx.lineTo(188+j*58,697+j*9);ctx.fill()
  }
  ctx.translate(1040,720);ctx.scale(sign,1);ctx.font='bold 90px Arial';ctx.textAlign='center';ctx.fillText('IndiYatra',0,0);ctx.restore()
 }
 // Fine panel joints on the aluminum skin.
 ctx.fillStyle='rgba(35,52,75,.16)'
 for(let x=420;x<3720;x+=98)ctx.fillRect(x,0,1,1024)
 const coat=pearl.clone();coat.map=new T.CanvasTexture(skin);coat.map.colorSpace=T.SRGBColorSpace;coat.map.anisotropy=8
 loft([[-30,0,-.85],[-29.8,.65,-.81],[-29.1,1.26,-.72],[-28,1.85,-.48],[-26,2.62,-.1],[-24,2.96],[-22,3],[16,3],[19,2.86,.12],[22,2.4,.53],[26,1.45,1.13],[29,.54,1.77],[30,.1,1.95],[30,0,1.95]],coat)
 const clip=new T.Plane(new T.Vector3(0,-1,0),4)
 coat.clippingPlanes=[clip,new T.Plane(new T.Vector3(-1,0,0),-21),new T.Plane(new T.Vector3(1,0,0),-17)]
 coat.clipIntersection=true
 const fans=[],lamps=[]
 function foil(path,depth,m){
  const g=new T.Shape(path.map(([x,y])=>new T.Vector2(x,y)))
  return mesh(new T.ExtrudeGeometry(g,{depth,bevelThickness:.045,bevelSize:.045,bevelSegments:3}),m)
 }
 // Two-sided paper-plane insignia, flush with the stabilizer.
 for(const side of [-1,1]){
  const decal=new T.Shape([new T.Vector2(21.4,7.2),new T.Vector2(25.9,9.5),new T.Vector2(24.55,5.3),new T.Vector2(23.65,6.92),new T.Vector2(25.1,8.65),new T.Vector2(23.2,7.05)])
  mesh(new T.ShapeGeometry(decal),pearl,0,0,side*.187)
 }
 foil([[16,2],[25,11.8],[27.8,11.8],[26,1.8]],.27,teal).position.z=-.135
 for(const side of [-1,1]){
  const wing=foil([[-7,1],[3,15],[12,29],[13,30],[14,30],[9,14],[7,1]],.29,pearl)
  wing.rotation.x=side*1.5;wing.position.y=-1.56
  const seams=new T.LineBasicMaterial({color:0x88929f,transparent:true,opacity:.63})
  function panel(points){
   const line=new T.Line(new T.BufferGeometry().setFromPoints(points.map(([x,y])=>new T.Vector3(x,y,side===1?-.053:.343))),seams)
   wing.add(line)
  }
  panel([[-5,3],[3.8,15],[12.6,29]])
  panel([[4.2,3],[7.7,15],[12.8,28]])
  panel([[5.6,3],[8.3,15],[13.3,28]])
  for(const span of [5,8,11,14,17,20,23]){
   const left=span<15?-7+(span-1)*.714:3+(span-15)*.643
   const right=span<14?7+(span-1)*.154:9+(span-14)*.313
   panel([[left+.64,span],[right-.1,span]])
  }
  const tail=foil([[19,0],[27,11],[29,11],[26,0]],.21,pearl)
  tail.rotation.x=side*1.46;tail.position.y=1.5
  for(let i=0;i<3;i++)mesh(new T.SphereGeometry(1,16,12),alloy,8+i*1.2,-.99+i*.32,side*(8+i*5)).scale.set(2,.19,.18)
  lamps.push(mesh(new T.SphereGeometry(.16),new T.MeshBasicMaterial({color:side>0?0x22ffb6:0xff3425}),13,.95,30*side))
  const z=side*9
  foil([[-5,-1],[-1,0],[2,-.65],[-3,-2]],.42,alloy).position.z=z-.21
  const tube=(a,b,l,x,m)=>mesh(new T.CylinderGeometry(a,b,l,56,1,true).rotateZ(Math.PI/2),m,x,-2.48,z)
  tube(1.72,1.85,1.05,-6,pearl);tube(1.85,1.57,3.65,-3.65,pearl);tube(1.31,.83,1.85,-1.1,alloy)
  tube(1.68,1.51,1,-6,dark)
  mesh(new T.TorusGeometry(1.645,.1,12,60).rotateY(Math.PI/2),alloy,-6.52,-2.48,z)
  mesh(new T.CircleGeometry(1.63,48).rotateY(-Math.PI/2),dark,-5.43,-2.48,z)
  const hub=mesh(new T.SphereGeometry(.32),alloy,-5.8,-2.48,z);fans.push(hub)
  for(let i=0;i<22;i++){
   const a=i*Math.PI/11
   const blade=mesh(new T.BoxGeometry(.1,1.2,.148),alloy,0,.9*Math.cos(a),.9*Math.sin(a),hub)
   blade.rotation.set(a,.53,.14)
  }
 }
 // A woven surface, shared by the carpet and upholstered panels.
 const weave=document.createElement('canvas')
 weave.width=weave.height=128
 const brush=weave.getContext('2d')
 brush.fillStyle='#c7c7c7';brush.fillRect(0,0,128,128)
 for(let i=0;i<128;i+=4)for(let j=0;j<128;j+=4){
  brush.fillStyle=(i+j)%8?'#fff':'#999'
  brush.fillRect(i,j,2,3)
 }
 const textile=new T.CanvasTexture(weave)
 textile.wrapS=textile.wrapT=T.RepeatWrapping
 textile.repeat.set(2,3);textile.anisotropy=4
 const cloth=paint(0xffffff,.02,.8)
 cloth.map=textile;cloth.bumpMap=textile;cloth.bumpScale=.001
 // Bake cushion edge shadows and two parallel stitched seams into the albedo.
 const upholstery=document.createElement('canvas')
 upholstery.width=upholstery.height=512
 const fabric=upholstery.getContext('2d')
 fabric.fillStyle=fabric.createPattern(weave,'repeat')
 fabric.fillRect(0,0,512,512)
 for(let i=0;i<4;i++){
  const shadow=fabric.createLinearGradient(0,0,0,120)
  shadow.addColorStop(0,'rgba(4,12,30,.54)')
  shadow.addColorStop(.41,'rgba(3,15,23,.10)')
  shadow.addColorStop(1,'transparent')
  fabric.fillStyle=shadow;fabric.fillRect(0,0,512,120)
  for(const y of [28,34]){
   fabric.fillStyle='#15151566';fabric.fillRect(24,y,464,3)
   fabric.fillStyle='#ffffff99'
   for(let x=26;x<484;x+=9)fabric.fillRect(x,y,6,1.5)
  }
  fabric.translate(512,0);fabric.rotate(Math.PI/2)
 }
 cloth.map=new T.CanvasTexture(upholstery)
 cloth.map.anisotropy=8
 const rug=cloth.clone();rug.color.setHex(0x293343)
 const floor=mesh(new T.BoxGeometry(38,.14,5.63),rug,-2,-.93)
 const shade=document.createElement('canvas')
 shade.width=512;shade.height=128
 const floorCtx=shade.getContext('2d')
 floorCtx.fillStyle='#fff';floorCtx.fillRect(0,0,512,128)
 for(const z of [21,64,107]){
  const gradient=floorCtx.createLinearGradient(0,z-24,0,z+24)
  ;[[0,'#fff'],[.18,'#787878'],[.5,'#343434'],[.82,'#787878'],[1,'#fff']].forEach(([p,c])=>gradient.addColorStop(p,c))
  floorCtx.fillStyle=gradient;floorCtx.fillRect(0,z-24,512,48)
 }
 floor.material.map=new T.CanvasTexture(shade)
 floor.material.map.anisotropy=4
 const trim=paint(0xd3ae75,.55),liner=paint(0xeae6de,.08,.52)
 const light=new T.MeshBasicMaterial({color:0xffedcb})
 const ceiling=new T.Group()
 const sky=new T.TextureLoader().load('/images/travel/cumulus.jpg')
 sky.colorSpace=T.SRGBColorSpace
 sky.repeat.set(.25,.56);sky.offset.set(.45,.14)
 const wall=new T.CylinderGeometry(2.93,2.93,37.5,72,1,true).rotateZ(Math.PI/2)
 mesh(wall,liner,-2,0,0,ceiling)
 scene.add(ceiling)
 for(const sign of [-1,1]){
  const aisle=.96*sign
  for(const edge of [-.23,.23])mesh(new T.BoxGeometry(37,.008,.019),trim,-2,-.856,aisle+edge)
  mesh(new T.BoxGeometry(37,.012,.01),light,-2,-.85,aisle+.19)
  // Continuous ceiling coves and individually jointed luggage bins.
  mesh(new RoundedBoxGeometry(37.8,.28,1.92,2,.12),liner,-2,1.81,sign*.89,ceiling)
  mesh(new RoundedBoxGeometry(37.8,.32,.85,2,.11),liner,-2,1.51,sign*.395,ceiling)
  for(const z of [.82,1.35,2.46])mesh(new T.BoxGeometry(37,.035,.048),light,-2,z>2?1.1:1.644,sign*z,ceiling)
  const bins=new T.InstancedMesh(new RoundedBoxGeometry(1.04,.47,1.1,3,.105),liner,35)
  const handles=new T.InstancedMesh(new RoundedBoxGeometry(.29,.034,.024,1,.012),alloy,35)
  const rims=new T.InstancedMesh(new RoundedBoxGeometry(.426,.634,.10,4,.048),liner,35)
  const glass=new T.InstancedMesh(new RoundedBoxGeometry(.339,.538,.064,4,.03),new T.MeshBasicMaterial({map:sky,color:new T.Color(2.1,2.4,2.7)}),35)
  for(let j=0;j<35;j++){
   const x=-20.1+j*1.06
   bins.setMatrixAt(j,new T.Matrix4().makeRotationX(-sign*.25).setPosition(x,1.43,sign*1.97))
   handles.setMatrixAt(j,new T.Matrix4().makeTranslation(x,1.385,sign*1.39))
   rims.setMatrixAt(j,new T.Matrix4().makeTranslation(x,.28,sign*2.87))
   glass.setMatrixAt(j,new T.Matrix4().makeTranslation(x,.28,sign*2.82))
  }
  const vents=new T.InstancedMesh(new T.CylinderGeometry(.036,.036,.012,12),dark,105)
  const reading=new T.InstancedMesh(new T.CylinderGeometry(.024,.024,.014,12),light,105)
  for(let i=0;i<105;i++){
   const x=-20.1+Math.floor(i/3)*1.06+(i%3-1)*.145
   vents.setMatrixAt(i,new T.Matrix4().makeTranslation(x,1.22,sign*1.88))
   reading.setMatrixAt(i,new T.Matrix4().makeTranslation(x,1.218,sign*1.88))
  }
  ceiling.add(bins,handles,rims,glass,vents,reading)
  // Service partitions framing the cross-aisle.
  for(const x of [-15.8,-8.84]){
   mesh(new RoundedBoxGeometry(.07,1.73,1.53,1,.03),liner,x,.012,sign*1.99)
   mesh(new T.BoxGeometry(.09,.036,1.53),trim,x,.79,sign*1.99)
  }
 }
 const ambient=new T.PointLight(0xffdfaf,3.2,6,1.65)
 ceiling.add(ambient)
 mesh(new T.BoxGeometry(.11,3.1,4.81),liner,-20.71,.61,0,ceiling)
 mesh(new T.BoxGeometry(.14,2.22,1.04),navy,-20.6,.25,0,ceiling)
 mesh(new T.BoxGeometry(.16,.08,4.75),light,-20.61,1.45,0,ceiling)
 ceiling.visible=false
 for(const x of [-20.88,16.85])mesh(new T.CircleGeometry(2.95,48).rotateY(Math.PI/2),pearl,x,0)
 const positions=inputs.map(input=>{
  const row=parseInt(input.value),col='ABCDEFGHJ'.indexOf(input.value.slice(-1))
  return new T.Vector3(-19.74+(row-10)*1.06+(row>=14?.51:0)+(row>=20?.6:0),-.86,[-2.46,-1.92,-1.38,-.54,0,.54,1.38,1.92,2.46][col])
 })
 function batch(w,h,d,x,y,z,mat,tilt=0){
  const o=new T.InstancedMesh(new RoundedBoxGeometry(w,h,d,1,.04),mat,positions.length)
  positions.forEach((p,i)=>o.setMatrixAt(i,new T.Matrix4().makeRotationZ(tilt).setPosition(p.x+x,p.y+y,p.z+z)))
  scene.add(o);return o
 }
 const seats=[batch(.153,.95,.48,.206,.77,0,cloth,-.13),batch(.558,.18,.467,-.107,.433,0,cloth,.065),batch(.159,.246,.412,.189,1.165,0,cloth,-.14)]
 batch(.031,.14,.39,.282,.285,0,navy,-.08)
 batch(.034,.012,.374,.284,.35,0,trim,-.08)
 batch(.42,.074,.42,0,.326,0,dark)
 for(const side of [-1,1]){
  batch(.081,.32,.05,.016,.156,side*.145,alloy,.14)
  batch(.42,.034,.043,0,.016,side*.145,dark)
  batch(.48,.047,.053,-.04,.67,.24*side,navy)
  batch(.026,.012,.016,-.21,.698,side*.24,alloy)
 }
 batch(.046,.266,.37,.313,.91,0,dark,-.13)
 const display=paint(0xffffff,.28,.2)
 const screen=document.createElement('canvas');screen.width=256;screen.height=160
 const pen=screen.getContext('2d')
 const bg=pen.createLinearGradient(0,0,0,160);bg.addColorStop(0,'#142641');bg.addColorStop(1,'#007c92')
 pen.fillStyle=bg;pen.fillRect(0,0,256,160)
 pen.fillStyle='white';pen.font='bold 32px sans-serif';pen.textAlign='center';pen.fillText('IndiYatra',128,85)
 pen.font='13px sans-serif';pen.fillText('W E L C O M E',128,113)
 display.map=new T.CanvasTexture(screen);display.map.colorSpace=T.SRGBColorSpace;display.emissiveMap=display.map
 display.emissive.setHex(0x6698ae)
 batch(.01,.225,.335,.341,.91,0,display,-.13)
 batch(.029,.294,.376,.277,.584,0,alloy,-.13)
 batch(.036,.031,.085,.302,.706,0,dark,-.13)
 batch(.11,.028,.33,.19,1.29,0,liner,-.13)
 batch(.02,.124,.33,.123,1.236,0,liner,-.14)
 for(const side of [-1,1]){
  batch(.55,.087,.048,-.04,.633,.24*side,dark)
  batch(.51,.018,.048,-.04,.68,.24*side,trim)
  batch(.105,.31,.062,.125,1.131,.2*side,navy,-.14)
  batch(.113,.45,.055,.105,.796,.20*side,navy,-.15)
  batch(.044,.014,.18,-.11,.53,.106*side,dark)
  batch(.055,.018,.051,-.11,.538,.038*side,alloy)
 }
 // Enclosed consoles and amber trim at the front of the cabin.
 const walnut=paint(0x482315,.12,.31)
 // Recessed mahogany writing shelves and brass reading lights.
 for(const p of positions){
  if(p.x>-16)continue
  mesh(new RoundedBoxGeometry(.244,.048,.46,2,.018),walnut,p.x-.584,-.12,p.z)
  mesh(new T.BoxGeometry(.222,.012,.34),navy,p.x-.584,-.09,p.z)
  mesh(new T.CylinderGeometry(.014,.014,.25,8),trim,p.x-.64,.021,p.z+.19)
  mesh(new T.CylinderGeometry(.04,.063,.084,12),light,p.x-.64,.158,p.z+.19)
 }
 for(const side of [-1,1]){
  for(const z of [.264,.786,1.638,2.181,2.695]){
   mesh(new RoundedBoxGeometry(4.14,.78,.043,2,.018),walnut,-18.18,-.42,z*side)
   mesh(new RoundedBoxGeometry(4.14,.046,.053,2,.018),trim,-18.18,-.016,z*side)
  }
  for(const x of [-20.32,-16.03,-9.10,15.98]){
   mesh(new RoundedBoxGeometry(.31,1.46,1.48,2,.042),liner,x,-.113,1.98*side)
   mesh(new RoundedBoxGeometry(.34,1.23,1.35,2,.038),alloy,x,-.14,1.98*side)
   mesh(new T.BoxGeometry(.35,.053,1.31),trim,x,.345,1.98*side)
  }
 }
 scene.traverse(object=>{
  if(!object.isMesh||object.parent===ceiling)return
  object.receiveShadow=true
  object.castShadow=object.material!==coat&&object!==floor
 })
 const palettes=[[0x45536a,0x58667c,0x79899e],[0x996248,0xc9966e,0xefd2a6],[0x553529,0x8c5f47,0xffdfb0]]
 function mark(highlight=-1,byClass=false){
  inputs.forEach((e,i)=>{
   const c=zone(e.value)
   const hovered=byClass?c===highlight:i===highlight
   seats.forEach((o,k)=>o.setColorAt(i,new T.Color(e.disabled?0x707780:hovered?0xff7e00:e.checked?0x00cabe:palettes[c][k])))
  })
  seats.forEach(o=>o.instanceColor.needsUpdate=true)
 }
 mark()
 return {ceiling,ambient,positions,seats,mark,clip,fans,lamps}
}
