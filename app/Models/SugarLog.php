<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SugarLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'snack_id',
        'snack_name',
        'amount_g',
        'total_sugar',
        'total_calories',
        'consumed_at',
        'notes',
    ];

    protected $casts = [
        'amount_g'       => 'float',
        'total_sugar'    => 'float',
        'total_calories' => 'float',
        'consumed_at'    => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function snack()
    {
        return $this->belongsTo(Snack::class);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('consumed_at', today());
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('consumed_at', [now()->startOfWeek(), now()->endOfWeek()]);
    }

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }
}
