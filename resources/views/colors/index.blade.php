<x-app-layout>
    <h1>Welcome to the color library</h1>
    @foreach($colors as $color)
        <h2>{{$color->name}}</h2>

    @endforeach
</x-app-layout>

