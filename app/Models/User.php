<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'weight',
        'height',
        'age',
        'gender',
        'activity_level',
        'daily_sugar_limit',
        'is_admin',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'is_admin'          => 'boolean',
        'weight'            => 'float',
        'height'            => 'float',
    ];

    public function sugarLogs()
    {
        return $this->hasMany(SugarLog::class);
    }

    public function getBmiAttribute()
    {
        if (!$this->weight || !$this->height) return null;
        $heightM = $this->height / 100;
        return round($this->weight / ($heightM * $heightM), 1);
    }

    public function getBmiCategoryAttribute()
    {
        $bmi = $this->bmi;
        if (!$bmi) return null;
        if ($bmi < 18.5) return 'Underweight';
        if ($bmi < 25) return 'Normal';
        if ($bmi < 30) return 'Overweight';
        return 'Obese';
    }

    /**
     * hitung limit harian gula berdasarkan pada saran who
     * menyesuaikan dengan BMI dan level aktivitas
     */
    public function calculateDailySugarLimit(): float
    {
        // WHO recommends max 25g/day for average adult
        $base = 25.0;

        // Adjust by gender
        if ($this->gender === 'male') {
            $base = 30.0;
        }

        // level aktivitas
        $activityMultiplier = match ($this->activity_level) {
            'sedentary'   => 0.8,
            'light'       => 1.0,
            'moderate'    => 1.2,
            'active'      => 1.3,
            'very_active' => 1.5,
            default       => 1.0,
        };

        // BMI
        $bmi = $this->bmi;
        $bmiMultiplier = 1.0;
        if ($bmi) {
            if ($bmi >= 30) $bmiMultiplier = 0.7;      // Obese: reduce limit
            elseif ($bmi >= 25) $bmiMultiplier = 0.85;  // Overweight
            elseif ($bmi < 18.5) $bmiMultiplier = 1.1;  // Underweight: slight increase
        }

        return round($base * $activityMultiplier * $bmiMultiplier, 1);
    }

    public function getTodaySugarAttribute()
    {
        return $this->sugarLogs()
            ->whereDate('consumed_at', today())
            ->sum('total_sugar');
    }

    public function getTodayProgressAttribute()
    {
        if (!$this->daily_sugar_limit) return 0;
        return min(100, round(($this->today_sugar / $this->daily_sugar_limit) * 100));
    }
}
