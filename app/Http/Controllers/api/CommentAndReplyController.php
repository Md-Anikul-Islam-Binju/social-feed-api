<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\CommentAndReply;
use App\Models\Feed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CommentAndReplyController extends Controller
{
    // Show Comments with Replies
    public function index(Feed $feed)
    {
        $comments = CommentAndReply::with(['user', 'replies.user'])
            ->where('feed_id', $feed->id)
            ->whereNull('parent_id')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'comments' => $comments
        ]);
    }

    // Add Comment
    public function store(Request $request, Feed $feed)
    {
        $validator = Validator::make($request->all(), [
            'comment' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $comment = CommentAndReply::create([
            'feed_id' => $feed->id,
            'user_id' => auth()->id(),
            'parent_id' => null,
            'comment' => $request->comment,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Comment added successfully.',
            'comment' => $comment
        ], 201);
    }

    // Add Reply
    public function reply(Request $request, CommentAndReply $comment)
    {
        $validator = Validator::make($request->all(), [
            'comment' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $reply = CommentAndReply::create([
            'feed_id' => $comment->feed_id,
            'user_id' => auth()->id(),
            'parent_id' => $comment->id,
            'comment' => $request->comment,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Reply added successfully.',
            'reply' => $reply
        ], 201);
    }
}
