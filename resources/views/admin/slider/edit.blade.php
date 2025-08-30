@extends('admin.layouts.master')
@section('content')
    <section class="section">
      <div class="section-header">
        <h1>Slider</h1>
      </div>

      <div class="section-body">
       
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h4>Edit Slider</h4>
           
              </div>
              <div class="card-body">
                <form action="{{ route('admin.slider.update',$slider->id) }}" method="POST" enctype="multipart/form-data">
                  @csrf
                  @method('PUT')
                <div class="form-group">
                    <label for="">Type</label>
                    <input type="text" name="type" value="{{ old('type',$slider->type) }}" class="form-control">
                </div>
                <div class="form-group">
                    <label for="">Preview</label> <br>
                  <img src="{{ asset($slider->banner) }}" width="300px" alt="">
                </div>
                <div class="form-group">
                    <label for="">Banner</label>
                    <input type="hidden" name="old_banner" value="{{ $slider->banner }}">
                    <input type="file" name="banner" class="form-control">
                </div>
                <div class="form-group">
                    <label for="">Title</label>
                    <input type="text" name="title" value="{{ old('title',$slider->title) }}" class="form-control">
                </div>
                <div class="form-group">
                    <label for="">Starting Price</label>
                    <input type="text" name="starting_price" value="{{ old('price',$slider->starting_price) }}" class="form-control">
                </div>
                <div class="form-group">
                    <label for="">Button URL</label>
                    <input type="text" name="btn_url" value="{{ old('btn_url',$slider->btn_url) }}" class="form-control">
                </div>
                <div class="form-group">
                    <label for="">Serial</label>
                    <input type="text" name="serial" value="{{ old('serial',$slider->serial) }}" class="form-control">
                </div>
                <div class="form-group">
                    <label for="inputState">Status</label>
                    <select name="status" class="form-control" id="status">
                        <option {{ $slider->status ==1 ? 'selected':'' }} value="1">Active</option>
                        <option {{ $slider->status ==0 ? 'selected':'' }} value="0">Inactive</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Create</button>
            </form>
              </div>
             
            </div>
          </div>
          
        </div>
       
      </div>
    </section>
 
@endsection