<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    protected $fillable = ['category_id', 'title', 'description', 'due_at', 'is_done'];

    protected function casts(): array
    {
        return [
            'due_at' => 'datetime',
            'is_done' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function isOverdue(): bool
    {
        return ! $this->is_done && $this->due_at && $this->due_at->isPast();
    }

    public function isDueToday(): bool
    {
        return ! $this->is_done && $this->due_at
            && $this->due_at->isToday() && ! $this->due_at->isPast();
    }
}
