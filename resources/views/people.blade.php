@extends('layout') @section('c')
@php($me=auth()->user())
<h1>الأشخاص</h1>
@if($me->allows('users.create'))<details><summary>شخص جديد</summary>@include('user',['u'=>null])</details>@endif
<div class="people">@foreach($users as $u)<a class="arch" href="/people/{{$u->id}}"><i>{{mb_substr($u->name,0,1)}}</i>{{$u->name}}<br><small>{{$u->tasks_count}} مهمة</small></a>@endforeach</div>
@endsection
