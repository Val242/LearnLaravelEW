<x-layout>
    <x-slot:title>
        Welcome to our team
</x:slot>
    @foreach ($teamMembers as $teamMember )
        <p>Name: {{$teamMember['name']}}</p>
        <p>Role: {{$teamMember['role']}}</p>
        <hr>
    @endforeach
</x-layout>