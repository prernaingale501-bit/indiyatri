// Input: Natural Earth 10m boundaries and zoom-6 Mapzen Terrarium elevation tiles.
import { readFileSync, writeFileSync } from 'node:fs';
import { execFileSync } from 'node:child_process';
import Delaunator from 'delaunator';
const regions=JSON.parse(readFileSync('output/terrain/countries.geojson')).features;
const japan=regions.find(f=>f.properties.name==='Japan').geometry.coordinates;
const heights=execFileSync('php',['-r',`
for($y=22;$y<=27;$y++){
 for($x=54;$x<=($y===27?54:57);$x++)$images[$x]=imagecreatefrompng("output/terrain/$x-$y.png");
 for($j=0;$j<256;$j++){
 $line='';
 foreach($images as $im)for($i=0;$i<256;$i++)$line.=pack("v",max(0,((imagecolorat($im,$i,$j)>>8)&65535)-32768));
 echo $line;
 }
}`],{maxBuffer:4000000});
function elevation(lon,lat){
 const x=Math.round((lon/360+.5)*16384)-54*256;
 const y=Math.round((1-Math.asinh(Math.tan(lat*Math.PI/180))/Math.PI)*8192)-22*256;
 return heights.readUInt16LE((y*1024+x)*2);
}
function inside(x,y,poly){
 let yes=false;
 for(let i=0,j=poly.length-1;i<poly.length;j=i++){
 const [a,b]=poly[i],[c,d]=poly[j];
 if((b>y)!=(d>y)&&x<(c-a)*(y-b)/(d-b)+a)yes=!yes;
 }
 return yes;
}
let seed=1;
const rand=()=>((seed=seed*16807%2147483647)/2147483647);
const land=[];
for(const [ring] of japan){
 const [lon,lat]=ring[0];
 const okinawa=lat>25.9&&lat<27.1&&lon>127&&lon<129;
 if(!okinawa&&(lat<30.3||lat>46||lon>146||ring.length<24))continue;
 const points=ring.slice(0,-1).map(([x,y])=>[x,y,0]),shore=points.length;
 const xs=points.map(p=>p[0]),ys=points.map(p=>p[1]);
 const right=Math.max(...xs),top=Math.max(...ys);
 for(let y=Math.min(...ys);y<top;y+=.029){
 for(let x=Math.min(...xs);x<right;x+=.029){
 const a=x+rand()*.022,b=y+rand()*.022;
 if(inside(a,b,ring))points.push([a,b,elevation(a,b)]);
 }}
 const tri=Delaunator.from(points).triangles;
 const faces=[];
 for(let i=0;i<tri.length;i+=3){
 const a=points[tri[i]],b=points[tri[i+1]],c=points[tri[i+2]];
 if((tri[i]<shore||tri[i+1]<shore||tri[i+2]<shore)&&!inside((a[0]+b[0]+c[0])/3,(a[1]+b[1]+c[1])/3,ring))continue;
 faces.push(tri[i],tri[i+1],tri[i+2]);
 }
 const vertices=points.flatMap(([x,y,h])=>[Math.round((okinawa?(x-127.87)*2.1-5.6:(x-137)*1.16)*1000),h,Math.round((okinawa?5.6-(y-26.4)*2:(37-y)*.95)*1000)]);
 land.push({shore,vertices,faces});
}
console.log(land.length,land.reduce((s,r)=>s+r.vertices.length/3,0));
const data=[new Uint32Array([land.length])];
for(const {shore,vertices,faces} of land)data.push(new Uint32Array([shore,vertices.length,faces.length]),new Int16Array(vertices),new Uint16Array(faces));
writeFileSync('public/japan.bin',Buffer.concat(data.map(a=>Buffer.from(a.buffer))));
