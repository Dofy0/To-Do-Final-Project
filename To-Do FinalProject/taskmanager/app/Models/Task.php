<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Task extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'category_id', 'due_date', 'status'];

    protected $casts = [
        'due_date' => 'date',
    ];

    /**
     * A task belongs to a category.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Check if the task is overdue (pending and past due date).
     */
    public function isOverdue(): bool
    {
        return $this->status === 'pending' && $this->due_date->isPast();
    }

    /**
     * Check if due today.
     */
    public function isDueToday(): bool
    {
        return $this->status === 'pending' && $this->due_date->isToday();
    }

    /**
     * Scope: filter by status.
     */
    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope: filter by category.
     */
    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    /**
     * Scope: order by due date ascending.
     */
    public function scopeByDueDate($query)
    {
        return $query->orderBy('due_date', 'asc');
    }
}
