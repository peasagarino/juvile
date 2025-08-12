<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Entry extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'entry_date',
        'story',
    ];

    public function media()
    {
        return $this->hasMany(EntryMedia::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}