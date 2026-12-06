<?php

namespace App\Models;

use Dom\Comment;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Post extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'content'
    ];

    public function comments() {
        return $this->hasMany(Comment::class);
    }

    protected function url(): Attribute {
        return Attribute::make (
            get: fn (mixed $value , array $attributes) => 
            env('APP_URL') . '/posts/show' . $attributes['slug'],
        );
    }
}
