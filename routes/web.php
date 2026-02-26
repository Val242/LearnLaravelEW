<?php

use App\Http\Controllers\Admin\InquiryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
//Route-View Approach
//Route::get('/', function () {
  //  return view('welcome');
//});

//Controller-View approach


//127.0.0.1/8080/about
//Route::get('/about', function(){
  //  return view('about');
//});




//Route::get("/contact-us", function(){
  //  return view('contact-us');
//});


//Route -> Controller -> View
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/contact-us', [PublicController::class, 'contactUs'])->name('contactUs');
Route::get('/team', [PublicController::class, 'team'])->name('team');
Route::get('/team/{name}', [PublicController::class, 'teamMember'])->name('team.member');

Route::post("/contact-us", [PublicController::class, "submitContactForm"])->name("contact-us.submit");

Route::prefix('/admin')->group(function(){
  Route::get('inquiries', [InquiryController::class, 'index'])-> name('admin.inquiries.index');

   Route::get('/inquiries/edit/{id}', [InquiryController::class, 'edit'])-> name('admin.inquiries.edit');

   Route::put('/inquiries/update/{id}', [InquiryController::class, 'update'])-> name('admin.inquiries.update');

   Route::delete('/inquiries/delete/{id}', [InquiryController::class, 'destroy'])->name('admin.inquiries.destroy');
});