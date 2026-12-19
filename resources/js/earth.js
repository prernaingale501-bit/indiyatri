import * as T from 'three';

// Orthographic projection shared with the geographic overlay and hit testing.
export function surface(canvas,onLoad){
 const layer=document.createElement('canvas');
 const context=layer.getContext('webgl2',{alpha:true,antialias:false});
 if(!context)return null;
 canvas.before(layer);layer.className='earth-surface';
 const renderer=new T.WebGLRenderer({canvas:layer,context,alpha:true});
 renderer.setSize(1024,1024,false);
 const camera=new T.OrthographicCamera(-1,1,1,-1,0,2);
 const scene=new T.Scene(),loader=new T.TextureLoader();
 const u={center:{value:new T.Vector2()},radius:{value:1},clock:{value:0},day:{value:null},clouds:{value:null}};
 function load(file,key){
 loader.load('/images/travel/'+file+'.jpg',map=>{
 map.wrapS=T.RepeatWrapping;map.anisotropy=4;
 u[key].value?.dispose();u[key].value=map;onLoad();
 });
 }
 load('earth','day');load('clouds','clouds');
 const material=new T.ShaderMaterial({uniforms:u,transparent:true,
 vertexShader:`varying vec2 xy;
 void main(){xy=position.xy;gl_Position=vec4(position.xy,0.,1.);}`,
 fragmentShader:`
 varying vec2 xy;
 uniform vec2 center;
 uniform float radius, clock;
 uniform sampler2D day,clouds;
 const float PI=3.14159265359;
 void main(){
 vec2 p=xy/radius;
 float r=length(p);
 if(r>1.){gl_FragColor=vec4(.32,.8,1.,.78*exp(-75.*(r-1.)));return;}
 vec3 n=vec3(p,sqrt(max(0.,1.-r*r)));
 float s=sin(center.y),c=cos(center.y);
 vec2 uv=vec2(.5+(atan(n.x,n.z*c-n.y*s)+center.x)/(2.*PI),.5+asin(clamp(n.y*c+n.z*s,-1.,1.))/PI);
 vec3 ground=texture2D(day,uv).rgb;
 float ocean=smoothstep(.02,.17,ground.b-ground.r)*smoothstep(.0,.12,ground.b-ground.g);
 float lush=smoothstep(-.025,.11,ground.g-ground.r);
 ground=mix(ground,ground*vec3(.69,1.03,.59),lush*(1.-ocean));
 ground=mix(ground,ground*vec3(.22,.61,.94),ocean);
 vec3 light=normalize(vec3(-.36,.67,.68));
 float diffuse=max(dot(light,n),0.);
 vec2 flow=uv+vec2(clock*.00032,0.);
 float cloud=texture2D(clouds,flow).r;
 float shadow=texture2D(clouds,flow+vec2(-.002,.003)).r;
 vec3 col=ground*(.58+.61*diffuse)*(1.-.37*shadow);
 float glare=pow(max(0.,dot(normalize(light+vec3(0.,0.,1.)),n)),55.);
 col+=vec3(1.,.93,.65)*glare*ocean*.42;
 col=mix(col,vec3(1.,.99,.97)*(.65+.5*diffuse),smoothstep(.055,.9,cloud)*.91);
 float fresnel=pow(1.-n.z,3.);
 col+=vec3(.26,.58,.95)*fresnel+vec3(.4,.62,1.)*pow(1.-n.z,10.);
 gl_FragColor=vec4(col,1.);
 }`});
 scene.add(new T.Mesh(new T.PlaneGeometry(2,2),material));
 let last=-1;
 return (longitude,latitude,scale,t)=>{
 if(!u.day.value)return;
 if(last<0&&renderer.capabilities.maxTextureSize>=8192)load('earth8k','day');
 last=t;u.clock.value=t;u.center.value.set(longitude,latitude);u.radius.value=scale;
 renderer.render(scene,camera);
 };
}
