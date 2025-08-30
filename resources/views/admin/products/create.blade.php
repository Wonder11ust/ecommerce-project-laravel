@extends('admin.layouts.master')
@section('content')
    <section class="section">
      <div class="section-header">
        <h1>Products</h1>
      </div>

      <div class="section-body">
       
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h4>Create Product</h4>
           
              </div>
              <div class="card-body">
                <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                  @csrf
                 <div class="form-group">
                      <label for="">Image</label>
                      <input type="file" name="image" class="form-control">
                  </div>
                <div class="form-group">
                    <label for="">Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control">
                </div>
               <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="inputState">Category</label>
                        <select name="category" class="form-control main-category" id="status">
                          <option value="">Select</option>
                          @foreach ($categories as $category)
                            
                          <option value="{{ $category->id }}">{{ $category->name }}</option>
                          @endforeach
                         
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="inputState">Sub Category</label>
                        <select name="sub_category" class="form-control sub-category" id="status">
                            <option value="">Select</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-group">
                        <label for="inputState">Child Category</label>
                        <select name="child_category" class="form-control child-category" id="status">
                            <option value="">Select</option>
                        </select>
                    </div>
                </div>
               </div>

               
                <div class="form-group">
                    <label for="inputState">Brand</label>
                    <select name="brand" class="form-control" id="brand">
                        <option value="">Select</option>
                        @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>
            
                <div class="form-group">
                  <label for="">SKU</label>
                  <input type="text" name="sku" value="{{ old('sku') }}" class="form-control">
              </div>
                <div class="form-group">
                  <label for="">Price</label>
                  <input type="text" name="price" value="{{ old('price') }}" class="form-control">
              </div>
                <div class="form-group">
                  <label for="">Offer Price</label>
                  <input type="text" name="offer_price" value="{{ old('offer_price') }}" class="form-control">
              </div>

              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="">Offer Start Date</label>
                    <input type="text" name="offer_start_date" value="{{ old('offer_start_date') }}" class="form-control datepicker">
                </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="">Offer End Date</label>
                    <input type="text" name="offer_end_date" value="{{ old('offer_end_date') }}" class="form-control datepicker">
                </div>
                </div>
              </div>

              <div class="form-group">
                <label for="">Stock Quantity</label>
                <input type="number" min="0" name="qty" value="{{ old('qty') }}" class="form-control">
            </div>
              <div class="form-group">
                <label for="">Video Link</label>
                <input type="text" name="video_link" value="{{ old('video_link') }}" class="form-control">
            </div>
              <div class="form-group">
                <label for="">Short Description</label>
                <textarea name="short_description" class="form-control" id="">{{ old('short_description') }}</textarea>
            </div>
              <div class="form-group">
                <label for="">Long Description</label>
                <textarea name="long_description" class="form-control summernote" id="">{{ old('long_description') }}</textarea>
            </div>

             
               
                <div class="form-group">
                  <label for="inputState">Product Type</label>
                  <select name="product_type" class="form-control" id="status">
                      <option value="">Select</option>
                      <option value="new_arrival">New Arrival</option>
                      <option value="featured_product">Featured Product</option>
                      <option value="top_product">Top Product</option>
                      <option value="best_product">Best Product</option>
                  </select>
              </div>
           
           
              
              <div class="form-group">
                <label for="">SEO Title</label>
                <input type="text" name="seo_title" value="{{ old('seo_title') }}" class="form-control">
            </div>
            <div class="form-group">
              
              <label for="">SEO Description</label>
              <textarea name="seo_description" class="form-control" id="">{{ old('seo_description') }}</textarea>
          </div>
              <div class="form-group">
                <label for="inputState">Status</label>
                <select name="status" class="form-control" id="status">
                    <option value="">Select</option>
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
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

@push('scripts')
<script>
  $(document).ready(function(){
    $('body').on('change','.main-category',function(e){
      let id = $(this).val();
     $.ajax({
        method:'GET',
        url:"{{ route('admin.product.get-subcategories') }}",
        data:{
          id:id
        },
        success:function(data){
          console.log(data);
          $('.sub-category').html('<option value="">Select</option>')
          $.each(data,function(i,item){
            $('.sub-category').append(`<option value="${item.id}">${item.name}</option>`)
          })
        },
        error:function(xhr,status,error){
          console.log(error);
        }
     })
    })

    //GET CHILD-CATEGORIES
    $('body').on('change','.sub-category',function(e){
      let id = $(this).val();
     $.ajax({
        method:'GET',
        url:"{{ route('admin.product.get-childcategories') }}",
        data:{
          id:id
        },
        success:function(data){
          console.log(data);
          $('.child-category').html('<option value="">Select</option>')
          $.each(data,function(i,item){
            $('.child-category').append(`<option value="${item.id}">${item.name}</option>`)
          })
        },
        error:function(xhr,status,error){
          console.log(error);
        }
     })
    })
  })
</script>
@endpush