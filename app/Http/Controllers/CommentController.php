<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required',
            'commentable_id' => 'required',
            'commentable_type' => 'required'
        ]);

        Comment::create([
            'content' => $request->content,
            'user_id' => Auth::id(),
            'commentable_id' => $request->commentable_id,
            'commentable_type' => $request->commentable_type
        ]);

        return back()->with('success', 'Comment added!');
    }

    public function like(Comment $comment)
    {
        $comment->likes++;
        $comment->save();

        return back();
    }


    public function edit(Comment $comment)
    {
        if ($comment->user_id !== Auth::id()) {
            return back()->with('error', 'You cannot edit others comments.');
        }

        return view('comments.edit', compact('comment'));
    }

    public function update(Request $request, Comment $comment)
{
    $request->validate([
        'content' => 'required|string|max:1000',
    ]);

    $comment->update([
        'content' => $request->content,
    ]);

    $type = strtolower(class_basename($comment->commentable_type));  
    $id   = $comment->commentable_id;

    $routeMap = [
        'character' => 'characters.show',
        'movie'     => 'movies.show',
        'casefile'  => 'cases.show',
        'gadget'    => 'gadgets.show',
    ];

    $routeName = $routeMap[$type] ?? null;

    if ($routeName) {
        return redirect()
            ->route($routeName, $id)
            ->with('success', 'Comment updated successfully!');
    }

    return redirect()->back()->with('success', 'Comment updated successfully!');
}



    public function destroy(Comment $comment)
    {
        if ($comment->user_id !== Auth::id()) {
            return back()->with('error', 'No permission');
        }

        $comment->delete();
        return back()->with('success', 'Comment deleted!');
    }
}
