<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;


class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = new User;
        $user->document  = 75123120;
        $user->fullname  = 'Jhon Wick';
        $user->gender    = 'Male';
        $user->birthdate = '1984-10-11';
        $user->phone     = '3148573757';
        $user->email     = 'jhonw@gmail.com';
        $user->password  = bcrypt('admin');
        $user->role      = 'Administrator';
        $user->save();

        DB::table('users')->insert([
        "document"   => 10559176121,
        "fullname"   => 'Lara Croft',
        "gender"     => 'Female',
        "birthdate"  => '1988-08-05',
        "phone"      => '3207393968',
        "email"      => 'larac@gmail.com',
        "password"   => bcrypt('12345'),
        "created_at" => now(),
        "updated_at" => now(),


        ]);
    }
}
