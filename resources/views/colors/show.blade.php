<x-app-layout>
    <h1>{{$color->name}}</h1>
    <p>{{$color->description}}</p>
    <p>Made by {{$color->user_id}}</p>
    @auth
        <a href="{{ route('colors.edit',$color->id) }}">edit</a>
    @endauth
</x-app-layout>
