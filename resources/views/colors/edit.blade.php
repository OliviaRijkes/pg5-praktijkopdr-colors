<x-app-layout>
    <h1>Edit the name and RGB code of your color</h1>
    <div id="color" class="h-28 w-28 bg-red-400"></div>
    <form action="{{route('colors.update',$color->id)}}" method="post" class="flex flex-col max-w-xl">
        @method('PATCH')
        @csrf
        <input type="hidden" name="user-id" value="{{Auth::user()->id}}">
        <label for="name">Name</label>
        <input type="text" name="name" value="{{$color->name}}">
        <label for="rgb-code">RGB code</label>
        <input type="text" name="rgb-code" value="{{$color->rgb_code}}">
        <label for="description">Description</label>
        <textarea name="description">Color made by {{Auth::user()->name}}</textarea>
        <button type="submit">Save into library</button>
    </form>
    <form action="{{route('colors.destroy',$color)}}" method="post">
        @csrf
        @method('DELETE')
        <button type="submit">delete</button>
    </form>
</x-app-layout>
