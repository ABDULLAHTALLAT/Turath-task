<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="csrf-token" content="{{csrf_token()}}"><title>تراث تسك</title>
<link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@400;600&family=Reem+Kufi:wght@600&display=swap" rel="stylesheet"><style>:root{--n:#0a2f4f;--s:#6bbdea}*{box-sizing:border-box}body{margin:0;font-family:'Alexandria',Tahoma,sans-serif;background:#f3f8fc;color:var(--n)}
header{display:flex;gap:16px;align-items:center;padding:10px 20px;background:#fff;border-bottom:3px solid var(--s)}header a{color:var(--n)}header img{height:44px}main{max-width:1000px;margin:auto;padding:16px}
input,select,button,textarea{font:inherit;padding:8px;border:1px solid #b9cfe0;border-radius:6px;max-width:100%}button{background:var(--n);color:#fff;cursor:pointer}
section,details{background:#fff;padding:14px;margin-bottom:12px;border-radius:10px}form{display:flex;flex-wrap:wrap;gap:8px;margin:6px 0}fieldset{border:1px solid var(--s)}
#box{height:60vh;overflow:auto;background:#e8f1f8;padding:10px;display:flex;flex-direction:column;gap:6px}.m{background:#fff;padding:8px 12px;border-radius:10px;max-width:80%;align-self:flex-end;white-space:pre-wrap}.me{align-self:flex-start;background:#cdeafb}.m img,.m video{max-width:240px;display:block}.big{font-size:56px}
h1,h2,h3,header b{font-family:'Reem Kufi',Tahoma,sans-serif}header{flex-wrap:wrap}header form{margin-inline-start:auto}
.people{display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:18px}
.arch{display:block;text-align:center;text-decoration:none;color:#fff;background:var(--n);padding:44px 12px 18px;border-radius:50% 50% 14px 14px/38% 38% 14px 14px;box-shadow:inset 0 0 0 6px var(--n),inset 0 0 0 10px var(--s);overflow-wrap:anywhere}
.arch i{display:block;font:600 48px 'Reem Kufi',sans-serif;color:var(--s)}.sticker{width:110px}#typing{min-height:1.5em;margin:4px 0}
@media(max-width:600px){main{padding:10px}form>input,form>select,form>button{flex:1 1 100%}.m{max-width:94%}#box{height:52vh}}
</style></head><body>
<header><img src="/logo.svg" alt="Turath Code"><b>تراث تسك</b>@auth<a href="/">اللوحة</a><a href="/people">الأشخاص</a>@if(auth()->user()->allows('chat.view'))<a href="/chat">الشات</a>@endif<form method="post" action="/logout">@csrf<button>خروج</button></form>@endauth</header>
<main>@if($errors->any())<section role="alert">{{$errors->first()}}</section>@endif @yield('c')</main></body></html>
