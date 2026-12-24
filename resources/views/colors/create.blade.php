<x-app-layout>
    <h2>Add here the name and RGB code of your color</h2>
    <div id="color" class="h-28 w-28 bg-red-400"></div>
    <form action="{{route('colors.store')}}" method="post" class="flex flex-col max-w-xl">
        @csrf
        <input type="hidden" name="user-id" value="{{Auth::user()->id}}">
        <label for="name">Name</label>
        <input type="text" name="name" value="{{old('name')}}">
        <label for="rgb-code">RGB code</label>
        <input type="text" name="rgb-code" value="{{old('rgb-code')}}">
        <label for="description">Description</label>
        <textarea name="description">Color made by {{Auth::user()->name}}</textarea>
        <button type="submit">Save into library</button>
    </form>
</x-app-layout>
