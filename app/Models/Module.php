<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'tkj_category',
    ];

    public function exercises()
    {
        return $this->hasMany(Exercise::class);
    }
}