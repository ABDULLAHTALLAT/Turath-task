<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Task extends Model {
    protected $fillable=['title','user_id','due_at','link','file','status'];
    protected $casts=['due_at'=>'datetime'];
    public function user(){ return $this->belongsTo(User::class); }
}
