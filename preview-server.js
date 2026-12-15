// Local-only preview backend. All commerce records and prices are fabricated in memory.
import http from 'node:http';
import fs from 'node:fs/promises';
import path from 'node:path';
import {fileURLToPath} from 'node:url';

const root=path.dirname(fileURLToPath(import.meta.url)),port=Number(process.env.PORT||8765);
const perfumeGroups={women:['Royal Patchouli','Freedom','Peony','Rosa','Iris','Crystal','Yakut','Pure','Velvet','Bloom','White','Glow','Vanora'],men:['Sky','Vano','Blue Night','Aman','Royal Amber','Aseel','Zafran','Terra','Red Wood','Wave','Ocean','Ember'],unisex:['River','Elegante','Oud Mood','Ofuq','Bidayah','Amber','Pure Vanilla','Aura','Voira','Vanilya','Royal Oud','Orman','Bella','Signature']};
const homeGroups={air:['Bukhoor','Fresh Vanilla','Crest','Lime'],spray:['Vanora','Dukhoon','Sweet','Vanilya','Glow'],mokh:['Vanilya','Coco','Glow'],oud:['Majlis Oud','Royal Oud','Ember Oud','Amber Oud'],lotion:['Vanilla','Coconut']};
const slug=(n,c)=>(c+'-'+n).toLowerCase().replace(/[^a-z0-9]+/g,'-').replace(/^-|-$/g,'');
const products=[];
for(const [category,names] of Object.entries({...perfumeGroups,...homeGroups}))for(const name of names){const price=Math.round((35+products.length*4.35)*100);products.push({sku:slug(name,category),name_en:name,category,description_en:'Preview catalogue item',image:'',price_fils:price,cost_fils:Math.round(price*.38),stock:Math.max(0,8-products.length%9),reorder_level:3,active:true})}
for(const [name,category] of [['Dehn Al Oud','oud'],['Royal Bokhour','bokhour'],['Cambodian Oud','oud']]){const price=Math.round((95+products.length*2.2)*100);products.push({sku:slug(name,category),name_en:name,category,description_en:'Preview catalogue item',image:'',price_fils:price,cost_fils:Math.round(price*.38),stock:6,reorder_level:3,active:true})}
const rates=['Abu Dhabi','Ajman','Dubai','Fujairah','Ras Al Khaimah','Sharjah','Umm Al Quwain'].map(emirate=>({emirate,fee_fils:1500,active:true}));
const balances=[{id:1,kind:'receivable',party:'Demo Retail Partner',description:'Sample balance',amount_fils:120000,due_at:'2026-12-01',settled_at:null},{id:2,kind:'payable',party:'Demo Supplier',description:'Sample invoice',amount_fils:75000,due_at:'2026-12-20',settled_at:null}];
const orders=[{id:1,reference:'DEMO-ORDER-001',customer_name:'Preview Shopper',email:'preview@example.com',phone:'+971500000000',emirate:'Dubai',total_fils:24500,status:'paid',fulfilment_status:'ready_for_collection',created_at:new Date().toISOString()}];
let expenses=1850;
const json=(res,status,value)=>{res.writeHead(status,{'content-type':'application/json; charset=utf-8','cache-control':'no-store'});res.end(JSON.stringify(value))};
const readBody=async req=>{let s='';for await(const c of req)s+=c;try{return JSON.parse(s)}catch{return {}}};
const server=http.createServer(async(req,res)=>{
 const u=new URL(req.url,'http://localhost'),method=req.method||'GET';
 if(u.pathname==='/api/products')return json(res,200,products.filter(x=>x.active));
 if(u.pathname==='/api/checkout'&&method==='POST'){const b=await readBody(req);return b.items?.length?json(res,200,{redirectUrl:'/demo-payment.html'}):json(res,400,{error:'Add a product before continuing.'})}
 if(u.pathname==='/api/admin/summary'&&method==='GET')return json(res,200,{sales:{revenue:425000,cogs:161500,gross:263500},lowStock:products.filter(x=>x.stock<=x.reorder_level).map(x=>({sku:x.sku,name_en:x.name_en,stock:x.stock,reorder_level:x.reorder_level})),overdue:[{kind:'receivable',amount:120000,count:1}]});
 if(u.pathname==='/api/admin/integrations'&&method==='GET')return json(res,200,['paymennt','quiqup'].map(provider=>({provider,configured:false,mode:provider==='paymennt'?'test':'staging',lastTestAt:null,lastTestOk:null,lastTestMessage:null})));
 if(u.pathname.startsWith('/api/admin/integrations/')&&['PUT','POST'].includes(method))return json(res,501,{ok:false,message:'External integration setup and connection tests require the production server. Nothing was saved in this local preview.'});
 if(u.pathname==='/api/admin/products'&&method==='GET')return json(res,200,products);
 if(u.pathname.startsWith('/api/admin/products/')&&method==='PATCH'){const p=products.find(x=>x.sku===decodeURIComponent(u.pathname.split('/').pop()));if(!p)return json(res,404,{error:'Unknown SKU'});Object.assign(p,await readBody(req));return json(res,200,p)}
 if(u.pathname==='/api/admin/orders'&&method==='GET')return json(res,200,orders);
 if(u.pathname==='/api/admin/finance'&&method==='GET')return json(res,200,{finance:{revenue:425000,cogs:161500,gross:263500,expenses,net:263500-expenses}});
 if(u.pathname==='/api/admin/shipping-rates'&&method==='GET')return json(res,200,rates);
 if(u.pathname.startsWith('/api/admin/shipping-rates/')&&method==='PATCH'){const r=rates.find(x=>x.emirate===decodeURIComponent(u.pathname.split('/').pop()));if(!r)return json(res,404,{error:'Unknown emirate'});const b=await readBody(req);r.fee_fils=Math.round(Number(b.fee_aed)*100);r.active=Boolean(b.active);return json(res,200,r)}
 if(u.pathname==='/api/admin/payables'&&method==='GET')return json(res,200,balances);
 if(u.pathname==='/api/admin/payables'&&method==='POST'){const b=await readBody(req);const row={id:balances.length+1,kind:b.kind,party:b.party,description:b.description||'',amount_fils:Math.round(Number(b.amount_aed)*100),due_at:b.due_at,settled_at:null};balances.push(row);return json(res,201,row)}
 if(u.pathname.startsWith('/api/admin/payables/')&&u.pathname.endsWith('/settled')&&method==='PATCH'){const id=Number(u.pathname.split('/')[4]),row=balances.find(x=>x.id===id);if(!row)return json(res,404,{error:'Balance not found'});row.settled_at=(await readBody(req)).settled?new Date().toISOString():null;return json(res,200,row)}
 if(u.pathname==='/api/admin/expenses'&&method==='POST'){const b=await readBody(req);expenses+=Math.round(Number(b.amount_aed)*100);return json(res,201,{ok:true})}
 let requestPath=decodeURIComponent(u.pathname==='/'?'/index.html':u.pathname);if(requestPath==='/admin')requestPath='/admin/index.html';const file=path.resolve(root,'.'+requestPath),relative=path.relative(root,file);if(relative.startsWith('..')||path.isAbsolute(relative))return res.writeHead(403).end();
 try{let data=await fs.readFile(file);if(file.endsWith('index.html')){const message='<div style="position:fixed;z-index:100;top:0;left:0;right:0;text-align:center;padding:7px;background:#f2c782;color:#24180b;font:12px system-ui">وضع معاينة فقط: بيانات تجريبية — لا يوجد دفع أو شحن حقيقي</div>';data=Buffer.from(data.toString().replace('<body>','<body>'+message))}res.writeHead(200,{'content-type':({'.html':'text/html; charset=utf-8','.css':'text/css; charset=utf-8','.js':'text/javascript; charset=utf-8','.svg':'image/svg+xml'})[path.extname(file)]||'application/octet-stream','cache-control':'no-store'});res.end(data)}catch{res.writeHead(404).end('Not found')}
});
server.listen(port,'127.0.0.1',()=>console.log('Local-only Al Bariq preview: http://127.0.0.1:'+port));
