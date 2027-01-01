<?php
namespace App\Http\Controllers;
use App\Models\{User,Task,Room,Message};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth,Storage};
use Illuminate\Validation\Rules\Password;

class App extends Controller {
    const PERMS=['المهام'=>['tasks.view'=>'عرض','tasks.create'=>'إضافة','tasks.update'=>'تعديل','tasks.delete'=>'حذف'],
        'المستخدمين'=>['users.view'=>'عرض','users.create'=>'إضافة','users.update'=>'تعديل','users.delete'=>'حذف'],
        'الشات'=>['chat.view'=>'عرض','chat.create'=>'إرسال','chat.groups'=>'إنشاء جروبات']];
    private function need(string $p){ abort_unless(auth()->user()->allows($p),403); }
    private function member(Room $room){ $this->need('chat.view'); abort_unless($room->users()->whereKey(auth()->id())->exists(),403); }

    public function login(Request $r){
        $c=$r->validate(['email'=>'required|email','password'=>'required']);
        if(!Auth::attempt($c)) return back()->withErrors(['email'=>'بيانات الدخول غير صحيحة']);
        $r->session()->regenerate(); return redirect('/');
    }
    public function logout(Request $r){ Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken(); return redirect('login'); }

    public function home(){
        $me=auth()->user();
        return view('home',[
            'tasks'=>$me->allows('tasks.view')?Task::with('user')->when(!$me->is_admin,fn($q)=>$q->where('user_id',$me->id))->latest()->get():collect(),
            'users'=>($me->allows('users.view')||$me->is_admin)?User::all():collect([$me]),'perms'=>self::PERMS]);
    }
    public function people(){
        $me=auth()->user(); $all=$me->allows('users.view');
        return view('people',['users'=>User::withCount('tasks')->when(!$all,fn($q)=>$q->whereKey($me->id))->get(),'perms'=>self::PERMS]);
    }
    public function person(User $user){
        $me=auth()->user(); abort_unless($me->id===$user->id||$me->allows('users.view'),403);
        $see=$me->is_admin||($me->id===$user->id&&$me->allows('tasks.view'));
        return view('person',['u'=>$user,'tasks'=>$see?$user->tasks()->latest()->get():[],'perms'=>self::PERMS]);
    }
    public function members(Request $r, Room $room){
        $this->member($room); $this->need('chat.groups'); abort_if($room->key,403);
        $d=$r->validate(['members'=>'array','members.*'=>'exists:users,id']); $room->users()->sync([...($d['members']??[]),auth()->id()]); return back();
    }
    public function saveTask(Request $r, ?Task $task=null){
        $this->need($task?'tasks.update':'tasks.create'); $me=$r->user();
        if($task) abort_unless($me->is_admin||$task->user_id===$me->id,403);
        $d=$r->validate(['title'=>'required|max:200','user_id'=>'nullable|exists:users,id','due_at'=>'nullable|date','link'=>'nullable|url:http,https|max:2000',
            'status'=>'nullable|in:new,doing,done','design'=>'nullable|file|max:102400|mimes:jpg,jpeg,png,webp,pdf,psd,ai,zip']);
        if(!$me->is_admin) $d['user_id']=$task?->user_id??$me->id;
        $d=array_filter($d,fn($v)=>$v!==null);
        $d['user_id']??=$task?->user_id??$me->id;
        if($r->hasFile('design')) $d['file']=$r->file('design')->store('designs','local');
        unset($d['design']);
        $task?$task->update($d):Task::create($d);
        return back();
    }
    public function deleteTask(Task $task){ $this->need('tasks.delete'); abort_unless(auth()->user()->is_admin||$task->user_id===auth()->id(),403); $task->delete(); return back(); }
    public function taskFile(Task $task){ $this->need('tasks.view'); abort_unless($task->file&&(auth()->user()->is_admin||$task->user_id===auth()->id()),403); return Storage::disk('local')->download($task->file); }

    // إدارة المستخدمين: الصلاحيات يحددها الأدمن فقط
    public function saveUser(Request $r, ?User $user=null){
        $this->need($user?'users.update':'users.create'); $me=$r->user();
        abort_if($user?->is_admin && !$me->is_admin,403);
        abort_if($user && !$me->is_admin && $r->filled('password'),403);
        $d=$r->validate(['name'=>'required|max:100','email'=>'required|email|unique:users,email,'.($user?->id??'NULL'),
            'password'=>[$user?'nullable':'required',Password::min(10)->letters()->numbers()],'permissions'=>'array']);
        if(empty($d['password'])) unset($d['password']);
        if($me->is_admin) $d['permissions']=array_values(array_intersect($d['permissions']??[],array_merge(...array_map('array_keys',array_values(self::PERMS)))));
        else unset($d['permissions']);
        $user?$user->update($d):User::create($d);
        return back();
    }
    public function deleteUser(User $user){ $this->need('users.delete'); abort_if($user->is_admin||$user->id===auth()->id(),403); $user->delete(); return back(); }

    public function chat(?Room $room=null){
        $this->need('chat.view'); if($room) $this->member($room);
        return view('chat',['room'=>$room,'rooms'=>Room::whereHas('users',fn($q)=>$q->whereKey(auth()->id()))->get(),'users'=>User::whereKeyNot(auth()->id())->get(['id','name'])]);
    }
    public function direct(User $user){
        $this->need('chat.create'); $ids=[auth()->id(),$user->id]; sort($ids);
        $room=Room::firstOrCreate(['key'=>implode('-',$ids)],['name'=>User::find($ids[0])->name.' / '.User::find($ids[1])->name]);
        $room->users()->syncWithoutDetaching($ids); return redirect("chat/$room->id");
    }
    public function createRoom(Request $r){
        $this->need('chat.groups');
        $d=$r->validate(['name'=>'required|max:100','members'=>'required|array','members.*'=>'exists:users,id']);
        $room=Room::create(['name'=>$d['name']]); $room->users()->sync([...$d['members'],auth()->id()]); return redirect("chat/$room->id");
    }
    public function messages(Request $r, Room $room){
        $this->member($room);
        $list=Message::with('user:id,name')->where('room_id',$room->id)->where('id','>',$r->integer('after'))->orderBy('id')->limit(100)->get()
            ->map(fn($m)=>['id'=>$m->id,'mine'=>$m->user_id===auth()->id(),'name'=>$m->user->name,'body'=>$m->body,'file'=>$m->file?url("messages/$m->id/file"):null,'fileName'=>$m->file_name,'mime'=>$m->mime,'time'=>$m->created_at->format('H:i')]);
        if($list->isNotEmpty()) $room->users()->updateExistingPivot(auth()->id(),['last_read_id'=>$list->last()['id']]);
        $read=$room->users()->whereKeyNot(auth()->id())->withPivot('last_read_id')->get()->min('pivot.last_read_id');
        return ['messages'=>$list,'read'=>(int)$read];
    }
    public function send(Request $r, Room $room){
        $this->member($room); $this->need('chat.create');
        $d=$r->validate(['body'=>'required_without:file|nullable|max:5000','file'=>'nullable|file|max:25600|mimes:jpg,jpeg,png,webp,gif,pdf,doc,docx,xls,xlsx,zip,txt,mp3,ogg,webm,mp4,m4a']);
        $m=['room_id'=>$room->id,'user_id'=>auth()->id(),'body'=>$d['body']??null];
        if($f=$r->file('file')) $m+=['file'=>$f->store('chat','local'),'file_name'=>$f->getClientOriginalName(),'mime'=>$f->getMimeType()];
        Message::create($m); rescue(fn()=>broadcast(new \App\Events\MessageSent($room->id))); return response()->noContent();
    }
    public function messageFile(Message $message){
        $this->member(Room::findOrFail($message->room_id)); abort_unless($message->file,404);
        $inline=preg_match('#^(image|audio|video)/#',$message->mime);
        return $inline?Storage::disk('local')->response($message->file):Storage::disk('local')->download($message->file,$message->file_name);
    }
}
