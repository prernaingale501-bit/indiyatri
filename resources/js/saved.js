export function savedPath(name){
 const path=localStorage.getItem('favorite:'+name)
 if(path?.startsWith('/')&&new URL(path,location.href).origin===location.origin)return path
 if(['India','Indonesia','Switzerland','France','Japan'].includes(name))return '/country/'+name.toLowerCase()
 return '/planner?destination='+encodeURIComponent(name)
}
