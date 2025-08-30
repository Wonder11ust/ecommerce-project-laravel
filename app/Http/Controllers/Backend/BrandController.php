<?php

namespace App\Http\Controllers\Backend;

use App\Models\Brand;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Traits\ImageUploadTrait;
use App\DataTables\BrandDataTable;
use App\Http\Controllers\Controller;

class BrandController extends Controller
{
    use ImageUploadTrait;
    /**
     * Display a listing of the resource.
     */
    public function index(BrandDataTable $dataTables)
    {
       return $dataTables->render('admin.brand.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.brand.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $request->validate([
        'logo'=>'required|image|max:2048',
        'name'=>'required|max:200',
        'is_featured'=>'required',
        'status'=>'required',
       ]);
       $logoPath =$this->uploadImage($request,'logo','uploads');
       $brand = new Brand();
       $brand->name = $request->name;
       $brand->slug = Str::slug($request->name);
       $brand->is_featured = $request->is_featured;
       $brand->status = $request->status;
       $brand->logo = $logoPath;
       $brand->save();

       toastr('Created Successfully!','success');
       return redirect()->route('admin.brand.index');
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
    public function edit(Brand $brand)
    {
        return view('admin.brand.edit',compact('brand'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Brand $brand)
    {
        $request->validate([
            'logo'=>'nullable|image|max:2048',
            'name'=>'required|max:200',
            'is_featured'=>'required',
            'status'=>'required',
           ]);
           $logoPath =$this->updateImage($request,'logo','uploads',$request->old_logo);
          // $brand = new Brand();
           $brand->name = $request->name;
           $brand->slug = Str::slug($request->name);
           $brand->is_featured = $request->is_featured;
           $brand->status = $request->status;
           $brand->logo =empty(!$logoPath) ? $logoPath : $brand->logo;
           $brand->save();
    
           toastr('Created Successfully!','success');
           return redirect()->route('admin.brand.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Brand $brand)
    {
        $brand->delete();
        $this->deleteImage($brand->logo);
        return response(['status'=>'success','message'=>'Deleted successfully']);
    }

    public function changeStatus(Request $request)
    {
        $brand = Brand::findOrFail($request->id);
        $brand->status = $request->status=='true' ? 1:0;
        $brand->save();
        return response(['message'=>'Status has been updated']);
    }
}
