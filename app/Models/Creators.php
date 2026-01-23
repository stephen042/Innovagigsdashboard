<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class creators extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'bio',
        'balance',
        'avatar',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function courses()
    {
        return $this->hasMany(Course::class, 'creator_id');
    }
}
