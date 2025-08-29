<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = [
        'post_id',
        'content',
        'auto_reply'  // هذا للحقل الذي سنضيفه للرد التلقائي
    ];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
