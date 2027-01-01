@extends('layout') @section('c')
<section>@foreach($rooms as $r)<a href="/chat/{{$r->id}}">{{$r->name}}</a> | @endforeach
@if(auth()->user()->allows('chat.create'))<p>محادثة خاصة: @foreach($users as $u)<a href="/direct/{{$u->id}}">{{$u->name}}</a> @endforeach</p>@endif
@if(auth()->user()->allows('chat.groups'))<details><summary>جروب جديد</summary><form method="post" action="/rooms">@csrf<input name="name" placeholder="اسم الجروب" required>@foreach($users as $u)<label><input type="checkbox" name="members[]" value="{{$u->id}}">{{$u->name}}</label>@endforeach<button>إنشاء</button></form></details>@endif</section>
@if($room)<h3>{{$room->name}}</h3><div id="box"></div>
@if(auth()->user()->allows('chat.create'))<div>@foreach(['😀','😂','😍','👍','🙏','❤️','🔥','🎉'] as $e)<button type="button" onclick="txt.value+='{{$e}}'">{{$e}}</button>@endforeach
ملصقات: @foreach(['🌹','👏','🤝','🕌'] as $e)<button type="button" onclick="send('{{$e}}')">{{$e}}</button>@endforeach</div>
<form onsubmit="event.preventDefault();send(txt.value,doc.files[0])"><input id="txt" placeholder="اكتب رسالة"><input id="doc" type="file"><button>إرسال</button><button type="button" id="mic" onclick="voice()">تسجيل صوتي</button></form>@endif
<script>
const url='/rooms/{{$room->id}}/messages';let last=0,busy=false,rec;
const el=(t,p={})=>Object.assign(document.createElement(t),p);
async function load(){if(busy)return;busy=true;try{for(const m of await (await fetch(url+'?after='+last,{headers:{Accept:'application/json'}})).json()){last=m.id;
const d=el('div',{className:'m'+(m.mine?' me':'')});d.append(el('small',{textContent:m.name+' '+m.time}));
if(m.body)d.append(el('div',{textContent:m.body,className:/^\p{Extended_Pictographic}\uFE0F?$/u.test(m.body)?'big':''}));
if(m.file){const k=m.mime.split('/')[0];d.append(k==='image'?el('img',{src:m.file}):k==='audio'||k==='video'?el(/voice/.test(m.fileName)?'audio':k,{src:m.file,controls:true}):el('a',{href:m.file,textContent:m.fileName}))}
box.append(d);box.scrollTop=box.scrollHeight}}finally{busy=false}}
async function send(body,file){const f=new FormData();if(body)f.append('body',body);if(file)f.append('file',file);
const r=await fetch(url,{method:'POST',body:f,headers:{Accept:'application/json','X-CSRF-TOKEN':document.querySelector('[name=csrf-token]').content}});
if(!r.ok)return alert('تعذر الإرسال');txt.value='';doc.value='';load()}
async function voice(){if(rec?.state==='recording')return rec.stop();const s=await navigator.mediaDevices.getUserMedia({audio:true});const c=[];rec=new MediaRecorder(s);
rec.ondataavailable=e=>c.push(e.data);rec.onstop=()=>{s.getTracks().forEach(t=>t.stop());mic.textContent='تسجيل صوتي';const t=rec.mimeType.includes('mp4')?'m4a':'webm';send('',new File(c,'voice.'+t,{type:rec.mimeType}))};rec.start();mic.textContent='إيقاف وإرسال'}
load();setInterval(load,3000)
</script>@endif
@endsection
