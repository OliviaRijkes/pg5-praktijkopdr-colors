<x-app-layout>
    <h1>Edit the name and RGB code of your color</h1>
    <div id="color" class="h-20 w-20 bg-red-400"></div>
    <form action="" method="post" @method()>
        <input type="hidden" name="user-id" value="{{}}">
        <label for="name">Name</label>
        <input type="text" name="name">
        <label for="rgb-code">RGB code</label>
        <input type="text" name="rgb-code">
        <label for="description">Description</label>
        <textarea name="description">Color made by {{}}</textarea>
        <button type="submit">Add to library</button>
    </form>
</x-app-layout>
