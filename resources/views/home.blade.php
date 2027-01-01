@extends('layout') @section('c')
@php($me=auth()->user())
<h2>صفحة {{$me->name}}</h2>
@if($me->allows('tasks.create'))<details><summary>مهمة جديدة</summary>@include('task',['t'=>null])</details>@endif
@foreach($tasks as $t)<section><b>{{$t->title}}</b> — {{$t->user->name}} — {{['new'=>'جديدة','doing'=>'جارية','done'=>'تمت'][$t->status]}}
@if($t->due_at)<p>التسليم: {{$t->due_at->format('Y-m-d H:i')}} @if($t->due_at->isPast()&&$t->status!=='done')(متأخرة)@endif</p>@endif
@if($t->link)<a href="{{$t->link}}" target="_blank" rel="noopener noreferrer">اللينك</a>@endif @if($t->file)<a href="/tasks/{{$t->id}}/file">تحميل التصميم</a>@endif
@if($me->allows('tasks.update'))<details><summary>تعديل</summary>@include('task',['t'=>$t])</details>@endif
@if($me->allows('tasks.delete'))<form method="post" action="/tasks/{{$t->id}}">@csrf @method('DELETE')<button>حذف</button></form>@endif</section>@endforeach
@if($me->allows('users.view')||$me->allows('users.create'))<h2>المستخدمين</h2>
@if($me->allows('users.create'))<details><summary>مستخدم جديد</summary>@include('user',['u'=>null])</details>@endif
@if($me->allows('users.view'))@foreach($users as $u)<details><summary>{{$u->name}}</summary>
@if($me->allows('users.update'))@include('user',['u'=>$u])@endif
@if($me->allows('users.delete')&&!$u->is_admin)<form method="post" action="/users/{{$u->id}}">@csrf @method('DELETE')<button>حذف</button></form>@endif</details>@endforeach @endif @endif
@endsection
