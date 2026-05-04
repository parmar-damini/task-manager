<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use SoftDeletes;

     protected $fillable = [
        'title',
        'description',
        'status',
        'priority',
        'due_date'
    ];

     protected function casts(): array
    {
        return [
            'created_at' => 'timestamp',
            'updated_at' => 'timestamp',
            'deleted_at' => 'timestamp',
        ];
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['status'] ?? null, function ($q, $status) {
                $q->where('status', $status);
            })
            ->when($filters['priority'] ?? null, function ($q, $priority) {
                $q->where('priority', $priority);
            })
            ->when($filters['search'] ?? null, function ($q, $search) {
                $q->where('title', 'like', '%' . $search . '%');
            });
    } 

    public function scopeSort(Builder $query, ?string $sort): Builder
    {
        if (!$sort) {
            return $query->latest();
        }

        $direction = str_starts_with($sort, '-') ? 'desc' : 'asc';
        $field = ltrim($sort, '-');

        if (in_array($field, ['due_date', 'created_at'])) {
            return $query->orderBy($field, $direction);
        }

        return $query;
    }
}
