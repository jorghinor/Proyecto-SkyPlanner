<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserStory extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'epic_id', // AÑADIDO: Ahora Laravel permitirá guardar este campo
        'sprint_id',
        'user_id',
        'scope',
        'priority',
        'title',
        'description',
        'acceptance_criteria',
        'estimated_hours',
        'status',
        'comment',
    ];

    protected function casts(): array
    {
        return [
            'estimated_hours' => 'decimal:2',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function epic(): BelongsTo
    {
        return $this->belongsTo(Epic::class);
    }

    public function sprint(): BelongsTo
    {
        return $this->belongsTo(Sprint::class);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(UserStoryAttachment::class);
    }
}
