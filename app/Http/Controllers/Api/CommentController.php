<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'author' => 'required|string|max:50',
            'comment_text' => 'required|string',
            'entry_id' => 'nullable|exists:entries,id',
            'fact_id' => 'nullable|exists:facts,id',
        ]);

        $comment = Comment::create($validated);

        return response()->json($comment, 201);
    }
}