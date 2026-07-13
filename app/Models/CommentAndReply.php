<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommentAndReply extends Model
{
    protected $table = 'comment_and_replies';

    protected $fillable = [
        'feed_id',
        'user_id',
        'parent_id',
        'comment',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function feed()
    {
        return $this->belongsTo(Feed::class);
    }

    // Replies
    public function replies()
    {
        return $this->hasMany(CommentAndReply::class, 'parent_id');
    }

    // Parent Comment
    public function parent()
    {
        return $this->belongsTo(CommentAndReply::class, 'parent_id');
    }
}
