<?php

namespace App\Http\Controllers;

use App\Models\Gadget;

class GadgetController extends Controller
{
    public function index()
    {
        $gadgets = Gadget::all();

        return view('gadgets.index', compact('gadgets'));
    }

    public function show(Gadget $gadget)
    {
        return view('gadgets.show', compact('gadget'));
    }
}
