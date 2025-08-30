<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Slider;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Brand;

class HomeController extends Controller
{
    public function index()
    {
        $sliders = Slider::where('status',1)->orderBy('serial','asc')->get();
        $brands = Brand::where('status',1)->where('is_featured',1)->get();
        return view('frontend.home.home',compact('sliders','brands'));
    }

}
