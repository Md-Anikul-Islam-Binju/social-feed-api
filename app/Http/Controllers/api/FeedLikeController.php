<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Feed;
use App\Models\FeedLike;
use Illuminate\Http\Request;

class FeedLikeController extends Controller
{
    // Like / Unlike
    public function toggle(Feed $feed)
    {
        $like = FeedLike::where('feed_id', $feed->id)
            ->where('user_id', auth()->id())
            ->first();

        if ($like) {

            $like->delete();

            return response()->json([
                'success' => true,
                'liked' => false,
                'message' => 'Feed unliked.'
            ]);
        }

        FeedLike::create([
            'feed_id' => $feed->id,
            'user_id' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'liked' => true,
            'message' => 'Feed liked.'
        ]);
    }

    // Users who liked the feed
    public function users(Feed $feed)
    {
        $users = $feed->likes()->with('user:id,first_name,last_name,email')->get();

        return response()->json([
            'success' => true,
            'total_likes' => $users->count(),
            'users' => $users
        ]);
    }
}
