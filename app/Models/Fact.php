<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Fact extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $fillable = [
        'fact_text',
        'person',
    ];

    public function media()
    {
        return $this->hasMany(FactMedia::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}