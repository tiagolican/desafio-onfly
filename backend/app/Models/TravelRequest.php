<?php

namespace App\Models;

use App\Enums\TravelRequestStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TravelRequest extends Model
{
    use HasFactory;
    protected $fillable = [
        'destination',
        'departure_date',
        'return_date',
    ];

    protected $casts = [
        'departure_date' => 'date',
        'return_date' => 'date',
        'approved_at' => 'datetime',
        'status' => TravelRequestStatus::class,
    ];

    // RELACIONAMENTOS
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by_user_id');
    }

    // SCOPE
    public function scopeOwnedBy(Builder $query, User $user): Builder
    {
        if ($user->isAdmin()) {
            return $query;
        }

        return $query->where('user_id', $user->id);
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['status'] ?? null, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($filters['destination'] ?? null, function ($query, $destination) {
                $query->where('destination', 'like', '%' . $destination . '%');
            })
            ->when(($filters['period_start'] ?? null) && ($filters['period_end'] ?? null), function ($query) use ($filters) {
                $query->whereBetween('departure_date', [
                    $filters['period_start'],
                    $filters['period_end']
                ]);
            });
    }

    // PROTEÇÃO DE IMUTABILIDADE
    protected static function booted()
    {
        static::updating(function ($model) {
            if ($model->isDirty('requester_name')) {
                throw new \DomainException('requester_name cannot be changed');
            }
        });
    }
}
