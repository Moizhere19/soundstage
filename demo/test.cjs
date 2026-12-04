/* Dependency-free checks of the actual page script, using a minimal DOM/audio double. */
const assert=require('node:assert/strict');
const fs=require('node:fs');
const vm=require('node:vm');
const {resolve}=require('node:path');
const html=fs.readFileSync(resolve(__dirname,'index.html'),'utf8'); 
const script=html.match(/<script>([\s\S]+?)<\/script>/)[1];
assert.equal(/(?:src|href)="https?:|@import|fetch\(/i.test(html),false);
class Element {
  constructor(){this.children=[]; this.listeners={}; this.value=''; this.dataset={}; this.style={setProperty(){}};this.attributes={};this._text='';}
  addEventListener(name,fn){(this.listeners[name]??=[]).push(fn);}
  event(name){return Promise.all((this.listeners[name]??[]).map(fn=>fn()));}
  append(...nodes){for(const n of nodes)this.insertBefore(n,null);}
  insertBefore(n,old){n.p=this; if(old)this.children.splice(this.children.indexOf(old),0,n);else this.children.push(n);}
  contains(n){return this===n||this.children.some(x=>x.contains(n));}
  remove(){if(this.p)this.p.children.splice(this.p.children.indexOf(this),1);}
  focus(){document.activeElement=this;}
  setAttribute(k,v){this.attributes[k]=v;}
  querySelector(s){for(const n of this.children){if(s.startsWith('.')&&n.className===s.slice(1)||s.startsWith('[data-index')&&n.dataset.index===s.split('"')[1])return n;const q=n.querySelector(s);if(q)return q;}return null;}
  set textContent(v){this._text=v;this.children=[];}
  get textContent(){return this._text||this.children.map(x=>x.textContent).join('');}
}
const elements=Object.fromEntries([...html.matchAll(/id="([^"]+)"/g)].map(([,k])=>[k,new Element]));
const themes=[...html.matchAll(/data-theme-choice="([^"]+)"/g)].map(([,k])=>Object.assign(new Element,{dataset:{themeChoice:k}}));
const document={getElementById:k=>elements[k],createElement:()=>new Element,querySelectorAll:()=>themes,documentElement:new Element};
const stored=new Map();
const localStorage={getItem:k=>stored.get(k)??null,setItem:(k,v)=>stored.set(k,v)};
const blobs=[];
const URL={createObjectURL:b=>{blobs.push(b);return 'blob:fixture-'+blobs.length;}};
const a=elements.audio;
Object.assign(a,{paused:true,readyState:1,duration:10,currentTime:0,src:'',muted:false,
  async play(){this.paused=false; await this.event('play');},
  pause(){this.paused=true; void this.event('pause');}});
const core={document,localStorage,URL,Blob};
vm.runInNewContext(script,core);
(async()=>{
 const e=elements, filter=(n)=>e.filters.children.find(b=>b.textContent===n), ids=()=>e.tracks.children.map(c=>Number(c.dataset.index));
 assert.deepEqual(ids(),[0,1,2,3]);
 e.search.value='glass'; await e.search.event('input');assert.deepEqual(ids(),[1]);
 e.search.value=''; await filter('Ambient').event('click');assert.deepEqual(ids(),[0,3]);
 await e.tracks.children[0].querySelector('.favcard').event('click');
 await filter('Favorites').event('click');assert.deepEqual(ids(),[0]);assert.equal(stored.get('soundstage-demo.favorites'),'[0]');
 await themes[1].event('click');assert.equal(document.documentElement.dataset.theme,'dark');
 await e.feature.event('click');assert.equal(a.paused,false);assert.equal(e.now.textContent,'Paper Glow');assert.equal(e.tracks.children[0].querySelector('.playcard').textContent,'Pause');
 const buf=Buffer.from(await blobs[0].arrayBuffer());assert.equal(buf.toString('ascii',0,4),'RIFF');assert.equal(buf.toString('ascii',8,12),'WAVE');assert.equal(buf.readUInt32LE(24),22050);assert.equal(buf.readUInt32LE(40),441000);assert.ok(buf.subarray(44).some(Boolean));
 await e.play.event('click');assert.equal(a.paused,true);
 e.seek.value='4.5';await e.seek.event('input');assert.equal(a.currentTime,4.5);
 await e.play.event('click');assert.equal(a.paused,false);
 await e.next.event('click');assert.equal(e.now.textContent,'Glass Arcade');
 await e.prev.event('click');assert.equal(e.now.textContent,'Paper Glow');assert.equal(blobs.length,2);
 await e.mute.event('click');assert.equal(a.muted,true);await e.mute.event('click');assert.equal(a.muted,false);
 console.log('PASS: local script catalog, filtering, favorites persistence write, theme, play/pause/seek/navigation/mute state, generated 10s PCM WAV, no external fetch/assets. DOM and audio double; browser test separate.');
})().catch(error=>{console.error(error);process.exitCode=1;});
