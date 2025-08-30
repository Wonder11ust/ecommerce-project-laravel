<?php 

use App\Models\ChildCategory;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\AdminController;
use App\Http\Controllers\Backend\BrandController;
use App\Http\Controllers\Backend\SliderController;
use App\Http\Controllers\Backend\ProfileController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\SubCategoryController;
use App\Http\Controllers\Backend\ChildCategoryController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\ProductImageGalleryController;
use App\Http\Controllers\Backend\ProductVariantController;
use App\Http\Controllers\Backend\ProductVariantItemController;
use App\Http\Controllers\Backend\VendorAdminProfileController;
use App\Http\Controllers\Backend\VendorProfileController;
use App\Models\ProductVariantItem;

Route::get('/dashboard',[AdminController::class,'dashboard'])->name('dashboard');

// profile route
Route::get('profile',[ProfileController::class,'index'])->name('profile');
Route::post('profile/update',[ProfileController::class,'updateProfile'])->name('profile.update');
Route::post('profile/update/password',[ProfileController::class,'updatePassword'])->name('password.update');

// Slider Routes
Route::resource('slider',SliderController::class);

// Category Route
Route::put('category/change-status',[CategoryController::class,'changeStatus'])->name('category.change-status');
Route::resource('category',CategoryController::class);
// SubCategory Route
Route::put('subcategory/change-status',[SubCategoryController::class,'changeStatus'])->name('sub-category.change-status');
Route::resource('sub-category',SubCategoryController::class);
// Child Category  Route
Route::put('child-category/change-status',[ChildCategoryController::class,'changeStatus'])->name('child-category.change-status');
Route::get('get-subcategories',[ChildCategoryController::class,'getSubCategories'])->name('get-subcategories');
Route::resource('child-category',ChildCategoryController::class);
// Brand Route
Route::put('brand/change-status',[BrandController::class,'changeStatus'])->name('brand.change-status');
Route::resource('brand',BrandController::class);
// Vendor Route
Route::resource('vendor-profile',VendorAdminProfileController::class);

// Route Products
Route::get('product/get-subcategories',[ProductController::class,'getSubCategories'])->name('product.get-subcategories');
Route::get('product/get-childcategories',[ProductController::class,'getChildCategories'])->name('product.get-childcategories');

Route::put('product/change-status',[ProductController::class,'changeStatus'])->name('product.change-status');
Route::resource('products',ProductController::class);
//product image gallery route
Route::resource('products-image-gallery',ProductImageGalleryController::class);
//product  variant
Route::put('change-status',[ProductVariantController::class,'changeStatus'])->name('products-variant.change-status');
Route::resource('products-variant',ProductVariantController::class);
//product variant Item

Route::get('products-variant-item/{productId}/{variantId}',[ProductVariantItemController::class,'index'])->name('products-variant-item.index');
Route::get('products-variant-item/create/{productId}/{variantId}',[ProductVariantItemController::class,'create'])->name('products-variant-item.create');
Route::post('products-variant-item',[ProductVariantItemController::class,'store'])->name('products-variant-item.store');
Route::get('products-variant-item-edit/{id}',[ProductVariantItemController::class,'edit'])->name('products-variant-item.edit');
Route::put('products-variant-item-edit/{id}',[ProductVariantItemController::class,'update'])->name('products-variant-item.update');
Route::delete('products-variant-item/{id}',[ProductVariantItemController::class,'destroy'])->name('products-variant-item.destroy');
Route::put('products-variant-item-status',[ProductVariantItemController::class,'changeStatus'])->name('products-variant-item.changestatus');

?>