<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('users',function(Blueprint $t){$t->boolean('is_admin')->default(false);$t->json('permissions')->nullable();});
        Schema::create('tasks',function(Blueprint $t){$t->id();$t->string('title');$t->foreignId('user_id')->constrained()->cascadeOnDelete();$t->dateTime('due_at')->nullable();$t->string('link',2000)->nullable();$t->string('file')->nullable();$t->string('status')->default('new');$t->timestamps();});
        Schema::create('rooms',function(Blueprint $t){$t->id();$t->string('name');$t->string('key')->nullable()->unique();$t->timestamps();});
        Schema::create('room_user',function(Blueprint $t){$t->foreignId('room_id')->constrained()->cascadeOnDelete();$t->foreignId('user_id')->constrained()->cascadeOnDelete();$t->unsignedBigInteger('last_read_id')->default(0);$t->primary(['room_id','user_id']);});
        Schema::create('messages',function(Blueprint $t){$t->id();$t->foreignId('room_id')->constrained()->cascadeOnDelete();$t->foreignId('user_id')->constrained()->cascadeOnDelete();$t->text('body')->nullable();$t->string('file')->nullable();$t->string('file_name')->nullable();$t->string('mime')->nullable();$t->timestamps();});
    }
    public function down(): void { foreach(['messages','room_user','rooms','tasks'] as $n) Schema::dropIfExists($n); }
};
