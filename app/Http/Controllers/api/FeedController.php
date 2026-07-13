<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Feed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FeedController extends Controller
{
    // Show Feed
    public function index()
    {
        $feeds = Feed::with('user')
            ->where(function ($query) {

                $query->where('visibility', 'public')
                    ->orWhere('user_id', auth()->id());

            })
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'feeds' => $feeds
        ]);
    }

    // Create Feed
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'content' => 'required|string',

            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            'visibility' => 'required|in:public,private',

        ]);

        if ($validator->fails()) {

            return response()->json($validator->errors(),422);

        }

        $image = null;

        if($request->hasFile('image')){

            $image = $request->file('image')
                ->store('feeds','public');

        }

        $feed = Feed::create([

            'user_id' => auth()->id(),

            'content' => $request->content,

            'image' => $image,

            'visibility' => $request->visibility,

        ]);

        return response()->json([
            'success' => true,
            'message' => 'Feed created successfully.',
            'feed' => $feed
        ],201);
    }
}
