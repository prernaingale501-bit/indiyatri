import * as icons from 'lucide';
import {writeFileSync} from 'node:fs';
const names='Umbrella Tag CreditCard BriefcaseBusiness Search Bell UserRound Globe Plane Hotel TrainFront Bus Compass Package Ticket MapPin Map Sparkles BadgeCheck Box CirclePlay BedDouble Mountain Landmark Cpu Soup Trees ShoppingBag Utensils Building2 House Luggage Binoculars FileText Car BookOpen Flower2 Zap Users Clock Languages Coins CalendarDays Image Video Play Send Heart BellRing ShieldCheck Waves Snowflake Leaf Sun TrainFrontTunnel CookingPot Shirt Coffee Gift ArrowRight Eye Maximize GalleryVerticalEnd Navigation Orbit Camera Cherry CircleDollarSign Palmtree Castle SunMedium Info ChevronDown Pause RotateCcw Minimize Plus Minus X Check Armchair Headphones Mail Trash2 Printer'.split(' ');
const output=names.map(name=>{
 const [,attrs,nodes]=icons[name];
 const body=nodes.map(([tag,attr])=>'<'+tag+' '+Object.entries(attr).map(([k,v])=>k+'="'+v+'"').join(' ')+'/>').join('');
 return '<symbol id="'+name+'" viewBox="'+attrs.viewBox+'">'+body+'</symbol>';
});
writeFileSync('public/travel-icons.svg','<svg xmlns="http://www.w3.org/2000/svg">'+output.join('\n')+'</svg>');
