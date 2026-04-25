<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserStoryAttachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_story_id',
        'user_id',
        'file_path',
        'original_name',
        'mime_type',
        'size',
        'comment',
    ];

    public function userStory(): BelongsTo
    {
        return $this->belongsTo(UserStory::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
