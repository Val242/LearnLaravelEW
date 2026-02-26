<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubmitContactFormRequest;
use App\Models\Inquiry;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index(){
        return view('welcome');
    }
    public function about(){
        return view('about');
    }
    public function contactUs(){
        $phoneNumber = '+237 671 369 673';
        $email = "ebongvalentine70@gmail.com";
        $facebook ="https://facebook.com/EbongValentine";
        $twitter = "https://x.com/EbongValentine";



        return view('contact-us', compact('phoneNumber','email','facebook', 'twitter'));
    }
    public function team(){
        $teamMembers = [
        [
            'name' =>  'Fongoh Martin',
            'role' => 'Software Engineer'
        ],
         [
            'name' =>  'Weno',
            'role' => 'Engineer'
        ],
          [
            'name' =>  'John Doe',
            'role' => 'Project management'
        ]

        //to send a variable into the view we use the with or the compact 

     ];
        return view('team', compact('teamMembers'));
    }

    public function teamMember($name){
        return view('teams.member', compact('name'));
    }

    public function submitContactForm(SubmitContactFormRequest $request){

   // $request -> validate([
      //   'name'=> ['required', 'string', 'min:10'],
       //  'email'=> ['required', 'email'],
      //   'message'=>['required', 'string', 'min:10']
    // ]);
    $validatedData = $request->validated();

    $inquiry = new Inquiry();
    $inquiry->name = $validatedData['name'];
    $inquiry->email = $validatedData['email'];
    $inquiry->message = $validatedData['message'];

    $inquiry->save();

    return redirect ()->back();

    dd($validatedData);

//   echo $request->input('name');
 //   echo $request->input('email');
   // echo $request->input('message');
    //echo $request->ip();
   

    }
}
