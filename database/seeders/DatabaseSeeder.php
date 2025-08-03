<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Kala;
use App\Models\Kalatype;
use App\Models\Requestkala;
use App\Models\User;

use App\Models\Usertype;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
//add user type with some user

        User::factory(1)->create(

        );







        //add some kala and kalatype and requested kala
        Kalatype::factory()->create(['type' => 'تعداد']);
         $kala=Kala::factory()->create();
//         Requestkala::factory(5)->create(['kala_id'=>$kala->id,'user_id'=>'2']);






        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
