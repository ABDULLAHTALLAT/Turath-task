<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
class User extends Authenticatable {
    protected $fillable=['name','email','password','permissions'];
    protected $hidden=['password','remember_token'];
    protected function casts(): array { return ['password'=>'hashed','permissions'=>'array','is_admin'=>'boolean']; }
    public function tasks(){ return $this->hasMany(Task::class); }
    public function allows(string $p): bool { return $this->is_admin || in_array($p,$this->permissions??[],true); }
}
