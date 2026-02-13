<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'text',
        'description',
        'image',
        'user_id',
    ];

    // Relationship (optional but recommended)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}