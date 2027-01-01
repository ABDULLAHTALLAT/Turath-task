<form method="post" action="/tasks{{$t?'/'.$t->id:''}}" enctype="multipart/form-data">@csrf @if($t)@method('PUT')@endif
<input name="title" value="{{$t?->title}}" placeholder="العنوان" required>
@if(auth()->user()->is_admin)<select name="user_id">@foreach($users as $u)<option value="{{$u->id}}" @selected($t?->user_id===$u->id)>{{$u->name}}</option>@endforeach</select>@endif
<input type="datetime-local" name="due_at" value="{{$t?->due_at?->format('Y-m-d\TH:i')}}"><input type="url" name="link" value="{{$t?->link}}" placeholder="لينك"><input type="file" name="design">
<select name="status">@foreach(['new'=>'جديدة','doing'=>'جارية','done'=>'تمت'] as $k=>$v)<option value="{{$k}}" @selected($t?->status===$k)>{{$v}}</option>@endforeach</select><button>حفظ</button></form>
