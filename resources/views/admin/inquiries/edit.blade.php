<x-layout>
    <x-slot:title>We are editing # {{$inquiry->id}}</x-slot>

    
<form method = 'POST' action ="{{ route('admin.inquiries.update', ['id' => $inquiry]) }}" >
    @csrf
    @method('PUT')
    <label >Name</label>
    @if ($errors-> has('name'))
        <span style="color: red">{{$errors -> first('name')}}</span>
    @endif
    <input type="text" name="name" value = {{  old('name')?? $inquiry->name}} >

    <label >Email</label>
       @if ($errors-> has('email'))
        <span style="color: red">{{$errors -> first('email')}}</span>
    @endif
    <input type="email" name="email" value = {{ old('email')?? $inquiry->email}} >
  
    <label >Message</label>
       @if ($errors-> has('message'))
        <span style="color: red">{{$errors -> first('message')}}</span>
    @endif
    <textarea name="message" rows="5" value = {{ old('message')?? $inquiry->message }}></textarea>
  
  
  <button>Update Inquiry</button>
</form>
</x-layout>