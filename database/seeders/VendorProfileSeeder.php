<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class VendorProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where('email','vendor@gmail.com')->first();

        $vendor = new Vendor();
        $vendor->banner = 'uploads/media_657c4f66f1d64.jpeg';
        $vendor->shop_name = 'Vendor Store';
        $vendor->phone = '12345';
        $vendor->email = 'vendor@gmail.com';
        $vendor->address = 'Jalan Pancasila Nomor 1';
        $vendor->description ='Shop Profile Description';
        $vendor->fb_link = 'fb/vendor.com';
        $vendor->tw_link = 'tw/vendor.com';
        $vendor->insta_link = 'ig/vendor.com';
        $vendor->user_id = $user->id;
        $vendor->save();
    }
}
