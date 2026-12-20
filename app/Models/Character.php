<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Character extends Model
{
    use HasFactory;

    protected $fillable = [
        'case_id',
        'name',
        'role',
        'profile',
        'photo',
    ];

    public function caseFile(): BelongsTo
    {
        return $this->belongsTo(CaseFile::class, 'case_id');
    }

    public function solution(): HasOne
    {
        return $this->hasOne(Solution::class, 'culprit_character_id');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class, 'selected_culprit_id');
    }
}
