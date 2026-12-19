import * as T from 'three';

let pending;
export function getTerrain(name){
 if(name!=='Japan')return null;
 return pending??=fetch('/japan.bin').then(r=>r.ok?r.arrayBuffer():null).catch(()=>null);
}

// Each island begins with its coastline vertices. Elevations are in metres.
export function relief(model,buffer,random,warm){
 const view=new DataView(buffer);
 let offset=0;
 const read=()=>{const n=view.getUint32(offset,true);offset+=4;return n};
 const count=read(),position=[],color=[],index=[],walls=[],tints=[],rims=[],trees=[];
 const hue=new T.Color(),coast=new T.Color(warm?0xffb742:0x15d9ff);
 for(let island=0;island<count;island++){
 const shore=read(),v=read(),f=read();
 const raw=new Int16Array(buffer,offset,v);offset+=2*v;
 const faces=new Uint16Array(buffer,offset,f);offset+=2*f;
 const start=position.length/3;
 for(let i=0;i<v;i+=3){
 const x=raw[i]*.001,z=raw[i+2]*.001,e=raw[i+1];
 const y=.26+Math.pow(e/3000,.76)*1.22;
 position.push(x,y,z);
 hue.set(e<40?0xa9bc4e:e<200?0x85af37:e<550?0x528f27:e<1200?0x346925:e<1950?0x365e42:0x888e79);
 if(e>2200||(z< -4.6&&e>960))hue.set(0xeefaff);
 hue.multiplyScalar(.65+random()*.65);color.push(hue.r,hue.g,hue.b);
 if(e>50&&e<1450&&random()<.15)trees.push([x,y,z]);
 }
 for(const id of faces)index.push(start+id);
 for(let i=0;i<shore;i++){
 const j=(i+1)%shore,x=raw[i*3]/1000,z=raw[i*3+2]/1000,u=raw[j*3]/1000,v=raw[j*3+2]/1000;
 rims.push(x,.28,z,u,.28,v);
 for(const [a,b,c] of [[x,.26,z],[u,.26,v],[x,-.35,z],[u,.26,v],[u,-.35,v],[x,-.35,z]]){
 walls.push(a,b,c);
 hue.set(b>0?0x535a42:0x092639).multiplyScalar(.6+random()*.75);
 if(b<0)hue.lerp(coast,random()*.26);
 tints.push(hue.r,hue.g,hue.b);
 }
 }
 }
 function geometry(vertices,colors,faces){
 const g=new T.BufferGeometry();
 g.setAttribute('position',new T.Float32BufferAttribute(vertices,3));
 if(colors)g.setAttribute('color',new T.Float32BufferAttribute(colors,3));
 if(faces)g.setIndex(faces);
 g.computeVertexNormals();return g;
 }
 // Delaunay's clockwise longitude/latitude winding is inverted on the XZ plane.
 for(let i=0;i<index.length;i+=3)[index[i],index[i+1]]=[index[i+1],index[i]];
 const land=new T.Mesh(geometry(position,color,index),new T.MeshStandardMaterial({vertexColors:true,roughness:.94,side:T.DoubleSide}));
 const edge=new T.Mesh(geometry(walls,tints),new T.MeshStandardMaterial({vertexColors:true,side:T.DoubleSide}));
 land.material.flatShading=false;
 land.material.onBeforeCompile=shader=>{
 shader.vertexShader='varying vec3 vLand;\n'+shader.vertexShader.replace('#include <begin_vertex>','#include <begin_vertex>\n vLand=position;');
 shader.fragmentShader='varying vec3 vLand;\n'+shader.fragmentShader.replace('#include <color_fragment>',`
 #include <color_fragment>
 vec2 texel=floor(vLand.xz*78.);
 float grain=fract(sin(dot(texel,vec2(12.9898,78.233)))*43758.5453);
 diffuseColor.rgb*=.72+grain*.55;
 `);
 };
 land.receiveShadow=edge.receiveShadow=true;
 model.add(land,edge,new T.LineSegments(geometry(rims),new T.LineBasicMaterial({color:warm?0xffde91:0x96ffff})));
 const glow=new T.Points(geometry(rims),new T.ShaderMaterial({
 transparent:true,depthWrite:false,blending:T.AdditiveBlending,
 uniforms:{hue:{value:coast}},
 vertexShader:`void main(){gl_Position=projectionMatrix*modelViewMatrix*vec4(position.x,-.32,position.z,1.);gl_PointSize=12.;}`,
 fragmentShader:`uniform vec3 hue;void main(){float a=max(0.,1.-length(gl_PointCoord-.5)*2.);gl_FragColor=vec4(hue,.32*a*a);}`
 }));
 model.add(glow);
 const forest=new T.InstancedMesh(new T.ConeGeometry(1,1,5),new T.MeshLambertMaterial(),trees.length);
 const matrix=new T.Matrix4();
 trees.forEach(([x,y,z],i)=>{
 const h=.05+random()*.19;matrix.makeScale(h*.32,h,h*.32);matrix.setPosition(x,y+h*.29,z);
 forest.setMatrixAt(i,matrix);forest.setColorAt(i,hue.set(random()<.5?0x28581d:0x508926).multiplyScalar(random()+.45));
 });
 model.add(forest);
}

// Detailed small-scale landmark architecture, built from the same local coordinate frame.
export function landmarks(model,island,random){
 const palette={vermilion:0xcb2411,slate:0x193841,ivory:0xfff1d1,gold:0xecab41,wood:0x3b231c};
 const materials=new Map();
 function put(g,x,y,z,c){
 if(!materials.has(c))materials.set(c,new T.MeshStandardMaterial({color:palette[c]||c,roughness:.64,metalness:c==='gold'?.54:.08,side:T.DoubleSide}));
 const m=new T.Mesh(g,materials.get(c));m.position.set(x,y,z);m.castShadow=m.receiveShadow=true;model.add(m);return m;
 }
 const cuboid=(x,y,z,w,h,d,c)=>put(new T.BoxGeometry(w,h,d),x,y,z,c);
 const rod=(x,y,z,r,h,c)=>put(new T.CylinderGeometry(r,r,h,8),x,y,z,c);
 function beam(a,b,r,c){
 const v=new T.Vector3(...a),w=new T.Vector3(...b),m=v.clone().lerp(w,.5);
 const o=rod(m.x,m.y,m.z,r,v.distanceTo(w),c);o.quaternion.setFromUnitVectors(new T.Vector3(0,1,0),w.sub(v).normalize());
 }
 const x=island?3.2:-1.48,z=island?-.5:1.62;
 cuboid(x,.47,z,1.38,.6,1.38,'slate');
 for(let layer=0;layer<5;layer++){
 const s=1-layer*.095,y=.9+layer*.56;
 cuboid(x,y,z,s,.46,s,'ivory');
 for(const side of [-1,1]){
 for(let j=-2;j<=2;j++)cuboid(x+j*s*.24,y,z+side*s*.51,.048,.46,.048,'vermilion');
 cuboid(x,y-.17,z+side*s*.56,s*1.22,.074,.065,'vermilion');
 cuboid(x+side*s*.52,y,z,.07,.47,s,'vermilion');
 }
 const roof=new T.CylinderGeometry(.43*s,1.18*s,.28,4,6);
 const pos=roof.attributes.position;
 for(let i=0;i<pos.count;i++){
 const k=pos.getY(i)/.28+.5,t=1-.23*Math.sin(k*Math.PI);
 pos.setX(i,pos.getX(i)*t);pos.setZ(i,pos.getZ(i)*t);
 }
 roof.computeVertexNormals();
 put(roof,x,y+.27,z,'slate').rotation.y=Math.PI/4;
 put(new T.CylinderGeometry(s*1.15,s*1.16,.038,4),x,y+.117,z,'gold').rotation.y=Math.PI/4;
 }
 rod(x,3.86,z,.028,1.05,'gold');
 for(let i=0;i<6;i++)rod(x,3.63+i*.085,z,.115-i*.012,.032,'gold');
 const tx=island?-3.45:-5.25,tz=island?1.12:2.48;
 for(const side of [-1,1]){
 rod(tx+.58*side,1.14,tz,.093,2,'vermilion').rotation.z=side*.045;
 rod(tx+.62*side,.52,tz,.122,.55,'slate');
 }
 cuboid(tx,1.76,tz,1.85,.115,.16,'vermilion');cuboid(tx,2.065,tz,2.1,.19,.24,'vermilion');
 cuboid(tx,1.88,tz,.23,.31,.2,'gold');
 for(let i=-5;i<5;i++)beam([tx+i*.24,2.16+i*i*.007,tz],[tx+(i+1)*.24,2.16+(i+1)**2*.007,tz],.081,'slate');
 if(!island){
 const point=(i,h)=>[3.2+(i%2?1:-1)*(.05+.54*(1-h/3)**2),.38+h,1.16+(i<2?1:-1)*(.05+.54*(1-h/3)**2)];
 for(let j=0;j<4;j++)for(let i=0;i<9;i++){
 const k=[1,3,0,2][j],a=i/3,b=(i+1)/3;
 beam(point(j,a),point(j,b),.034,'vermilion');
 beam(point(j,a),point(k,b),.016,i===5?'ivory':'vermilion');
 }
 cuboid(3.2,1.82,1.16,.57,.22,.57,'ivory');rod(3.2,3.45,1.16,.04,.95,'vermilion');
 for(let i=0;i<12;i++){
 const h=.3+random()*.92;
 cuboid(3.4+random()*.75,.35+h*.5,.4+random()*.63,.16,h,.14,i%2?'ivory':0x70949f);
 }
 }
 // A single instanced draw for all blossom clusters.
 const count=island?12:7,blooms=new T.InstancedMesh(new T.IcosahedronGeometry(1,0),new T.MeshStandardMaterial({roughness:.87}),count*140);
 const m=new T.Matrix4();
 for(let i=0;i<count;i++){
 const a=2*Math.PI*i/count;
 const bx=island?Math.cos(a)*4.9:[-6.3,-4.2,-2.41,-.55,1.2,3.9,5.7][i],bz=island?Math.sin(a)*3.35:[3.4,2.33,1.43,.9,.86,-1.55,-5.54][i];
 rod(bx,.81,bz,.055,.93,'wood');
 for(let k=0;k<5;k++)beam([bx,.84,bz],[bx+Math.cos(k*1.26)*.4,1.29,bz+Math.sin(k*1.26)*.39],.027,'wood');
 for(let j=0;j<140;j++){
 const r=.05+random()*.095;
 m.makeScale(r,r*.9,r);m.setPosition(bx+(random()-.5)*.84,1.22+random()*.41,bz+(random()-.5)*.76);
 blooms.setMatrixAt(i*140+j,m);blooms.setColorAt(i*140+j,new T.Color([0xd64182,0xff86b6,0xffd3eb][j%3]));
 }
 }
 blooms.castShadow=true;model.add(blooms);
}
export function garden(model,random){
 const ground=new T.CircleGeometry(6.98,128);
 const material=new T.ShaderMaterial({
 uniforms:{clock:{value:0}},
 vertexShader:`varying vec2 st;void main(){st=position.xy;gl_Position=projectionMatrix*modelViewMatrix*vec4(position,1.);}`,
 fragmentShader:`varying vec2 st;uniform float clock;
 void main(){
 float ripple=sin(st.y*42.+sin(st.x*9.+clock)+sin(st.y*9.-clock*.5)+clock*1.4);
 float glitter=pow(max(0.,ripple),8.)*pow(abs(sin(st.x*3.+st.y+clock*.5)),8.);
 vec3 c=mix(vec3(.015,.27,.32),vec3(.035,.75,.8),.5+.35*sin(st.x+st.y*.32)+ripple*.08);
 gl_FragColor=vec4(c+vec3(.46,.72,.85)*glitter*.72,1.);
 }`
 });
 const water=new T.Mesh(ground,material);water.rotation.x=-Math.PI/2;water.position.y=.185;model.add(water);
 model.userData.time=material.uniforms.clock;
 const g=new T.PlaneGeometry(13.65,13.65,150,150);
 g.rotateX(-Math.PI/2);
 const pos=g.attributes.position,colors=[];
 for(let i=0;i<pos.count;i++){
 const x=pos.getX(i),z=pos.getZ(i);
 const stream=Math.abs(z-1.46-.73*Math.sin(x*.91));
 const r=Math.hypot(x,z);
 let y=.48+.11*Math.cos(x*4.7)+.11*Math.sin(z*5+x*.92)+.17*random();
 y+=Math.max(0,-z-2)*.22;
 y*=Math.min(1,(stream-.94)*1.45,(6.36-r+.27*Math.sin(6*x+z))*1.42);
 pos.setY(i,Math.max(.025,y));
 const color=new T.Color(y<.37?0x696b63:y>.86?0x244824:random()>.5?0x396f31:0x648d22);
 color.multiplyScalar(.7+random()*.53);colors.push(color.r,color.g,color.b);
 }
 const valid=[];
 for(let i=0;i<g.index.count;i+=3){const tri=[g.index.getX(i),g.index.getX(i+1),g.index.getX(i+2)];if(tri.every(k=>Math.hypot(pos.getX(k),pos.getZ(k))<6.91))valid.push(...tri)}
 g.setIndex(valid);g.computeVertexNormals();g.setAttribute('color',new T.Float32BufferAttribute(colors,3));
 const floor=new T.Mesh(g,new T.MeshStandardMaterial({vertexColors:true}));
 floor.receiveShadow=true;model.add(floor);
 const wood=new T.MeshStandardMaterial({color:0xb82a10});
 for(let i=-10;i<=10;i++){
 const h=.52+.49*Math.cos(i*.15);
 const plank=new T.Mesh(new T.BoxGeometry(.84,.076,.155),wood);
 plank.position.set(.14,h,i*.16+1.6);plank.rotation.x=.44*Math.sin(i*.15);model.add(plank);
 for(const side of [-1,1]){
 const rail=new T.Mesh(new T.BoxGeometry(.065,.067,.185),wood);
 rail.position.set(.14+side*.38,h+.32,i*.16+1.6);rail.rotation.x=plank.rotation.x;model.add(rail);
 if(i%3===0){
 const post=new T.Mesh(new T.BoxGeometry(.06,.48,.06),wood);
 post.position.set(.14+side*.38,h+.15,i*.16+1.6);model.add(post);
 }
 }
 }
}
