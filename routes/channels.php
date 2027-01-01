<?php
use Illuminate\Support\Facades\Broadcast;
Broadcast::channel('room.{id}', fn($user,$id)=>$user->allows('chat.view')&&\App\Models\Room::find($id)?->users()->whereKey($user->id)->exists());
