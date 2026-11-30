<x-app-layout>
    <h2>hello world</h2>
    @foreach($colors as $color)
        <h2>{{$color->name}}</h2>

    @endforeach
</x-app-layout>

