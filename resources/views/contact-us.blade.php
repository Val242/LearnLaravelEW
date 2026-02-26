 <x-layout>
   <x-slot:title>
    We are in the contact us page
   </x-slot>

    <a href="/">Home</a>
    
    <h2> You can contact us via </h2>

    <ul>
        <li>{{$phoneNumber}}</li>
        <li>{{$email}}</li>
        <li>{{$facebook}}</li>
        <li>{{$twitter}}</li>
    </ul>

    <hr><hr>



<form method = 'POST' action ="{{ route('contact-us.submit') }}" >
    @csrf
    <label >Name</label>
    @if ($errors-> has('name'))
        <span style="color: red">{{$errors -> first('name')}}</span>
    @endif
    <input type="text" name="name" value = {{ old("name") }} >

    <label >Email</label>
       @if ($errors-> has('email'))
        <span style="color: red">{{$errors -> first('email')}}</span>
    @endif
    <input type="email" name="email" value = {{ old("email") }} >
  
    <label >Message</label>
       @if ($errors-> has('message'))
        <span style="color: red">{{$errors -> first('message')}}</span>
    @endif
    <textarea name="message" rows="5" value = {{ old("message") }}></textarea>
  
  
  <button>Contact us</button>
</form>
</x-layout>
