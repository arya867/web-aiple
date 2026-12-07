<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exercise extends Model
{
    use HasFactory;

    protected $fillable = [
        'module_id',
        'title',
        'problem_statement',
        'starter_code',
        'expected_output',
        'test_cases',
    ];

    protected $casts = [
        'test_cases' => 'array',
    ];

    public function module()
    {
        return $this->belongsTo(Module::class);
    }
}
