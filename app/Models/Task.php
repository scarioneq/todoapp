<?php

namespace App\Models;

use Database\Factories\TaskFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable([
    'user_id',
    'project_id',
    'section_id',
    'title',
    'description',
    'due_date',
    'priority',
    'recurrence',
    'recurrence_days',
    'completed_at',
    'position',
])]
class Task extends Model
{

    use HasFactory;

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'completed_at' => 'datetime',
            'recurrence_days' => 'array',
            'priority' => 'integer',
            'position' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function scopeActive(Builder $query): void
    {
        $query->whereNull('completed_at');
    }

    public function scopeCompleted(Builder $query): void
    {
        $query->whereNotNull('completed_at')->latest('completed_at');
    }

    public function scopeDueToday(Builder $query): void
    {
        $query->whereDate('due_date', today());
    }

    public function scopeUpcoming(Builder $query): void
    {
        $query->whereDate('due_date', '>=', today())->orderBy('due_date');
    }

    public function scopeSomeday(Builder $query): void
    {
        $query->whereNull('due_date');
    }

    public function isCompleted(): bool
    {
        return $this->completed_at !== null;
    }

    public function isRecurring(): bool
    {
        return $this->recurrence !== null;
    }

    public function isInbox(): bool
    {
        return $this->project_id === null;
    }
}
