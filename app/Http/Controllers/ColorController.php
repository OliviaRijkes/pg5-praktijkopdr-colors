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
        $request->validate([
            'name' => 'required',
            'rgb-code' => 'required',
            'description' => 'required',
        ]);
        $color = new Color();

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
        //
    }
    public function update(Request $request, Color $color)
    {
        //
    }

    //remove
    public function destroy(Color $color)
    {
        //
    }
}
