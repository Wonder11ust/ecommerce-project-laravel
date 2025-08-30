@extends('admin.layouts.master')
@section('content')
    <section class="section">
      <div class="section-header">
        <h1>Category</h1>
      </div>

      <div class="section-body">
       
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h4>Create Catgeory</h4>
               
              </div>
              <div class="card-body">
               <form action="{{ route('admin.sub-category.update',$subCategory->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="">Category Id</label>
                    <select name="category_id" id="" class="form-control">
                      @foreach ($categories as $category)
                        @if ($category->id == $subCategory->category_id)
                        <option value="{{ $category->id }}" selected>{{ $category->name }}</option>
                        @else  
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endif
                      @endforeach
                    </select>
                   
                </div>
                <div class="form-group">
                    <label for="">Name</label>
                    <input type="text" name="name" value="{{ old('name',$subCategory->name) }}" class="form-control">
                </div>
                <div class="form-group">
                    <label for="inputState">Status</label>
                    <select name="status" class="form-control" id="status">
                        <option {{ $subCategory->status ==1? 'selected': '' }}  value="1">Active</option>
                        <option {{ $subCategory->status ==0? 'selected': '' }} value="0">Inactive</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Update New Sub Category</button>
               </form>
              </div>
             
            </div>
          </div>
          
        </div>
       
      </div>
    </section>
   

@endsection