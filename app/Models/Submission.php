<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'exercise_id',
        'submitted_code',
        'status',
        'output',
        'attempt_count',
        'support_level_used', // Tambahan untuk AI Fading
    ];

    /**
     * Relasi ke User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Exercise
     */
    public function exercise()
    {
        return $this->belongsTo(Exercise::class);
    }
}
