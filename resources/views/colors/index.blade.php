<x-app-layout>
    <h1>Welcome to the color library</h1>
    @auth
        <a href="{{ route('colors.create') }}">add a new color</a>
    @endauth
    @foreach($colors as $color)
        <article>
            <a href="{{route('colors.show',$color->id)}}">
                <h2>{{$color->name}}</h2>
                <div class="color"></div>
            </a>
        </article>
    @endforeach
</x-app-layout>

