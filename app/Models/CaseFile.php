<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CaseFile extends Model
{
    use HasFactory;

    protected $table = 'cases';

    protected $fillable = [
        'genre_id',
        'case_code',
        'title',
        'slug',
        'tagline',
        'synopsis',
        'briefing',
        'chronology',
        'difficulty',
        'cover_image',
        'status',
    ];

    public function genre(): BelongsTo
    {
        return $this->belongsTo(Genre::class, 'genre_id');
    }

    public function characters(): HasMany
    {
        return $this->hasMany(Character::class, 'case_id');
    }

    public function evidences(): HasMany
    {
        return $this->hasMany(Evidence::class, 'case_id');
    }

    public function clues(): HasMany
    {
        return $this->hasMany(Clue::class, 'case_id');
    }

    public function hints(): HasMany
    {
        return $this->hasMany(Hint::class, 'case_id');
    }

    public function motiveOptions(): HasMany
    {
        return $this->hasMany(MotiveOption::class, 'case_id');
    }

    public function solution(): HasOne
    {
        return $this->hasOne(Solution::class, 'case_id');
    }

    public function investigations(): HasMany
    {
        return $this->hasMany(Investigation::class, 'case_id');
    }
}