<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder {
    public function run(): void {
        $p=env('ADMIN_PASSWORD'); abort_if(strlen((string)$p)<12,500,'Set ADMIN_PASSWORD (12+ chars) in .env');
        User::forceCreate(['name'=>'Admin','email'=>env('ADMIN_EMAIL','admin@turath.test'),'password'=>bcrypt($p),'is_admin'=>true]);
    }
}
