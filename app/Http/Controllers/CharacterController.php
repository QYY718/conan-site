<?php
namespace App\Http\Controllers;

use App\Models\Character;

class CharacterController extends Controller
{
    public function index()
    {
        $characters = Character::all();
        return view('characters.index', compact('characters'));
    }

    public function show(Character $character)
    {
        $character->load(['comments.user']);
        return view('characters.show', compact('character'));
    }

    
}
