@extends('layout') @section('c')
<section>@foreach($rooms as $r)<a href="/chat/{{$r->id}}">{{$r->name}}</a> | @endforeach
@if(auth()->user()->allows('chat.create'))<p>محادثة خاصة: @foreach($users as $u)<a href="/direct/{{$u->id}}">{{$u->name}}</a> @endforeach</p>@endif
@if(auth()->user()->allows('chat.groups'))<details><summary>جروب جديد</summary><form method="post" action="/rooms">@csrf<input name="name" placeholder="اسم الجروب" required>@foreach($users as $u)<label><input type="checkbox" name="members[]" value="{{$u->id}}">{{$u->name}}</label>@endforeach<button>إنشاء</button></form></details>@endif</section>
@if($room)<h3>{{$room->name}}</h3>
@if(!$room->key&&auth()->user()->allows('chat.groups'))<details><summary>أعضاء الجروب</summary><form method="post" action="/rooms/{{$room->id}}/members">@csrf @method('PUT')@foreach($users as $u)<label><input type="checkbox" name="members[]" value="{{$u->id}}" @checked($room->users->contains($u->id))>{{$u->name}}</label>@endforeach<button>حفظ</button></form></details>@endif<div id="box"></div>
@if(auth()->user()->allows('chat.create'))<div>@foreach(['😀','😂','😍','👍','🙏','❤️','🔥','🎉'] as $e)<button type="button" onclick="txt.value+='{{$e}}'">{{$e}}</button>@endforeach
@foreach(['ok','thanks','great','wait'] as $k)<button type="button" onclick="send('[sticker:{{$k}}]')"><img src="/stickers/{{$k}}.svg" width="32" alt="{{$k}}"></button>@endforeach</div><p id="typing" aria-live="polite"></p>
<form onsubmit="event.preventDefault();send(txt.value,doc.files[0])"><input id="txt" oninput="typingNow()" placeholder="اكتب رسالة"><input id="doc" type="file"><button>إرسال</button><button type="button" id="mic" onclick="voice()">تسجيل صوتي</button></form>@endif
<script src="https://cdn.jsdelivr.net/npm/pusher-js@8.4.0/dist/web/pusher.min.js"></script><script src="https://cdn.jsdelivr.net/npm/laravel-echo@2.1.5/dist/echo.iife.js"></script>
<script>
const url='/rooms/{{$room->id}}/messages';let last=0,busy=false,again=false,rec,ch,tt,sentAt=0;
const el=(t,p={})=>Object.assign(document.createElement(t),p);
async function load(){if(busy){again=true;return}busy=true;try{const j=await (await fetch(url+'?after='+last,{headers:{Accept:'application/json'}})).json();for(const m of j.messages){last=m.id;
const d=el('div',{className:'m'+(m.mine?' me':'')});d.append(el('small',{textContent:m.name+' '+m.time}));
const st=m.body?.match(/^\[sticker:(ok|thanks|great|wait)\]$/);if(st)d.append(el('img',{src:'/stickers/'+st[1]+'.svg',className:'sticker'}));else if(m.body)d.append(el('div',{textContent:m.body,className:/^\p{Extended_Pictographic}\uFE0F?$/u.test(m.body)?'big':''}));
if(m.file){const k=m.mime.split('/')[0];d.append(k==='image'?el('img',{src:m.file}):k==='audio'||k==='video'?el(/voice/.test(m.fileName)?'audio':k,{src:m.file,controls:true}):el('a',{href:m.file,textContent:m.fileName}))}
if(m.mine){const c=el('small',{textContent:' ✓'});c.dataset.id=m.id;d.append(c)}
box.append(d);box.scrollTop=box.scrollHeight}
document.querySelectorAll('[data-id]').forEach(c=>{if(+c.dataset.id<=j.read)c.textContent=' ✓✓'});
if(j.messages.some(m=>!m.mine))ch?.whisper('read',{})}finally{busy=false;if(again){again=false;load()}}}
function typingNow(){if(Date.now()-sentAt>1500){sentAt=Date.now();ch?.whisper('typing',{name:@json(auth()->user()->name)})}}
async function send(body,file){const f=new FormData();if(body)f.append('body',body);if(file)f.append('file',file);
const r=await fetch(url,{method:'POST',body:f,headers:{Accept:'application/json','X-CSRF-TOKEN':document.querySelector('[name=csrf-token]').content}});
if(!r.ok)return alert('تعذر الإرسال');txt.value='';doc.value='';load()}
async function voice(){if(rec?.state==='recording')return rec.stop();const s=await navigator.mediaDevices.getUserMedia({audio:true});const c=[];rec=new MediaRecorder(s);
rec.ondataavailable=e=>c.push(e.data);rec.onstop=()=>{s.getTracks().forEach(t=>t.stop());mic.textContent='تسجيل صوتي';const t=rec.mimeType.includes('mp4')?'m4a':'webm';send('',new File(c,'voice.'+t,{type:rec.mimeType}))};rec.start();mic.textContent='إيقاف وإرسال'}
try{const echo=new Echo({broadcaster:'reverb',key:@json(config('broadcasting.connections.reverb.key')),wsHost:location.hostname,wsPort:@json((int)config('broadcasting.connections.reverb.options.port',8080)),wssPort:@json((int)config('broadcasting.connections.reverb.options.port',443)),forceTLS:location.protocol==='https:',enabledTransports:['ws','wss'],auth:{headers:{'X-CSRF-TOKEN':document.querySelector('[name=csrf-token]').content}}});
ch=echo.private('room.{{$room->id}}').listen('MessageSent',load).listenForWhisper('read',()=>load()).listenForWhisper('typing',e=>{typing.textContent=e.name+' يكتب الآن…';clearTimeout(tt);tt=setTimeout(()=>typing.textContent='',3000)})}catch(e){console.warn(e)}
load();setInterval(load,15000)
</script>@endif
@endsection
