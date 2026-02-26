<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateInquiryRequest;
use App\Models\Inquiry;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function index(){
        $inquiries = Inquiry::all();
      
        return view('admin.inquiries.index',compact('inquiries'));
    }
    
    public function edit(int $id){
       $inquiry = Inquiry::find($id);
     //  dd($inquiry->toArray());

          return view('admin.inquiries.edit',compact('inquiry'));
    }

    public function update(UpdateInquiryRequest $request,int $id){
        $validated = $request->validated();
        $inquiry = Inquiry::find($id);
     
     
         $inquiry->name = $validated['name'];
         $inquiry->email = $validated['email'];
         $inquiry->message = $validated['message'];

         $inquiry->save();

           return redirect()->route('admin.inquiries.index');

      
    }
      public function destroy(int $id){
            $inquiry = Inquiry::find($id);
            dd($inquiry);
        }
}
