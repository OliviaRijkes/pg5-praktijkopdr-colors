<?php

namespace App\Http\Controllers;

use App\Models\Color;
use Illuminate\Http\Request;

class ColorController extends Controller
{
    public function index()
    {
        $colors = Color::all();
        return view('colors.index', compact('colors'));
    }

    //create
    public function create()
    {
        return view('colors.create');
    }
    public function store(Request $request)
    {
        print_r($request->all());
        $request->validate([
            'user-id' => 'required',
            'name' => 'required',
            'rgb-code' => 'required|max:6',
            'description' => 'required',
        ]);
        $color = new Color();
        $color->user_id = $request->input('user-id');
        $color->name = $request->input('name');
        $color->rgb_code = $request->input('rgb-code');
        $color->description = $request->input('description');

        $color->save();

        return redirect()->route('colors.index');
    }

    //show
    public function show(Color $color)
    {
        return view('colors.show', compact('color'));
    }

    //edit
    public function edit(Color $color)
    {
        return view('colors.edit', compact('color'));
    }
    public function update(Request $request, Color $color)
    {
        print_r($request->all());
        $request->validate([
            'user-id' => 'required',
            'name' => 'required',
            'rgb-code' => 'required|max:6',
            'description' => 'required',
        ]);
        $color->user_id = $request->input('user-id');
        $color->name = $request->input('name');
        $color->rgb_code = $request->input('rgb-code');
        $color->description = $request->input('description');
        $color->save();
        return redirect()->route('colors.index');
    }

    //remove
    public function destroy(Color $color)
    {
        print_r($color);
        $color->delete();
        return redirect()->route('colors.index');
    }
}
