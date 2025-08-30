<?php

namespace App\Http\Controllers\Backend;

use App\DataTables\SliderDataTable;
use App\Http\Controllers\Controller;
use App\Models\Slider;
use App\Traits\ImageUploadTrait;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    use ImageUploadTrait;
    /**
     * Display a listing of the resource.
     */
    public function index(SliderDataTable $dataTable)
    {
      
        return $dataTable->render('admin.slider.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.slider.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'banner'=>'image|required|max:2048',
            'type'=>'string|max:200',
            'title'=>'required|max:200',
            'starting_price'=>'max:200',
            'btn_url'=>'url',
            'serial'=>'required|integer',
            'status'=>'required'
        ]);
        $slider =new Slider();

        // Handle File Upload
       $imagePath = $this->uploadImage($request,'banner','uploads');

        $slider->type = $request->type;
        $slider->banner =$imagePath;
        $slider->title = $request->title;
        $slider->starting_price = $request->starting_price;
        $slider->btn_url = $request->btn_url;
        $slider->serial = $request->serial;
        $slider->status = $request->status;
        $slider->save();

        toastr('Created Successfully!','success');
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Slider $slider)
    {
        return view('admin.slider.edit',[
            'slider'=>$slider
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Slider $slider)
    {
        $validatedData = $request->validate([
            'banner'=>'image|nullable|max:2048',
            'type'=>'string|max:200',
            'title'=>'required|max:200',
            'starting_price'=>'max:200',
            'btn_url'=>'url',
            'serial'=>'required|integer',
            'status'=>'required'
        ]);

        // $slider =new Slider();

        // Handle File Upload
       $imagePath = $this->updateImage($request,'banner','uploads',$request->old_banner);
        
        $slider->type = $request->type;
        $slider->banner =empty(!$imagePath) ? $imagePath : $slider->banner;
        $slider->title = $request->title;
        $slider->starting_price = $request->starting_price;
        $slider->btn_url = $request->btn_url;
        $slider->serial = $request->serial;
        $slider->status = $request->status;
        $slider->save();


        toastr('Updated Successfully!','success');
        return redirect()->route('admin.slider.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $slider = Slider::findOrfail($id);
        $this->deleteImage($slider->banner);
        $slider->delete();
        return response(['status'=>'success','message'=>'Deleted successfully']);
    }
}
