<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@handymade.test']);

        if (! $admin->exists) {
            // forceFill dipakai karena 'role' sengaja tidak boleh diisi lewat mass assignment
            $admin->forceFill([
                'name' => 'Admin HandyMade',
                'password' => 'Admin12345!',   // otomatis di-hash oleh cast 'hashed'
                'role' => 'admin',
            ])->save();
        }
    }
}