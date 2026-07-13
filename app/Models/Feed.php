<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feed extends Model
{
    protected $fillable = [
        'user_id',
        'content',
        'image',
        'visibility',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function likes()
    {
        return $this->hasMany(FeedLike::class);
    }
    public function comments()
    {
        return $this->hasMany(CommentAndReply::class)->whereNull('parent_id');
    }

}
