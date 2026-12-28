<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $users =User::factory(4)->create();
        foreach($users as $user)
            {
                $user->profile()->create(['name'=>$user->name]);
                Post::factory(5)->for($user)->create();
            }
    }
}
