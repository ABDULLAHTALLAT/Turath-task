@extends('layout') @section('c')
@php($me=auth()->user())
<div class="people"><div class="arch"><i>{{mb_substr($u->name,0,1)}}</i>{{$u->name}}</div></div>
@if($me->allows('chat.create')&&$me->id!==$u->id)<p><a href="/direct/{{$u->id}}">راسل {{$u->name}}</a></p>@endif
@foreach($tasks as $t)<section><b>{{$t->title}}</b> {{$t->due_at?->format('Y-m-d H:i')}}</section>@endforeach
@if($me->allows('users.update'))<details><summary>تعديل</summary>@include('user')</details>@endif
@if($me->allows('users.delete')&&!$u->is_admin&&$me->id!==$u->id)<form method="post" action="/users/{{$u->id}}">@csrf @method('DELETE')<button>حذف</button></form>@endif
@endsection
