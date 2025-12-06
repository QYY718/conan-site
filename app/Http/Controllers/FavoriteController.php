<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Favorite;
use App\Models\Character;
use App\Models\Movie;
use App\Models\CaseFile;
use App\Models\Gadget;

class FavoriteController extends Controller
{
    public function toggle($type, $id)
    {
        $user = Auth::user();

        $model = match ($type) {
            'character' => Character::class,
            'movie'     => Movie::class,
            'case'      => CaseFile::class,
            'gadget'    => Gadget::class,
            default     => null,
        };

        if (!$model) {
            abort(404, "Invalid favorite type.");
        }

        $item = $model::findOrFail($id);

        $existing = Favorite::where('user_id', $user->id)
            ->where('target_type', $model)
            ->where('target_id', $id)
            ->first();

        if ($existing) {
            $existing->delete();
            return back()->with('success', 'Collection has been cancelled.');
        }

        Favorite::create([
            'user_id'     => $user->id,
            'target_type' => $model,
            'target_id'   => $id,
        ]);

        return back()->with('success', 'Item has been added to your favorites.');
    }
}
