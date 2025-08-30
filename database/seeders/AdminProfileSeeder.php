<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AdminProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where('email','admin@gmail.com')->first();

       $vendor = new Vendor();
       $vendor->banner = 'uploads/media_657c4f66f1d64.jpeg';
       $vendor->phone = '12345';
       $vendor->shop_name = 'Admin Store';
       $vendor->email = 'anton@gmail.com';
       $vendor->address = 'Jalan Pancasila Nomor 1';
       $vendor->description ='Contoh Deskripsi Vendor Profile';
       $vendor->fb_link = 'fb.com';
       $vendor->tw_link = 'tw.com';
       $vendor->insta_link = 'ig.com';
       $vendor->user_id = $user->id;
       $vendor->save();
    }
}
