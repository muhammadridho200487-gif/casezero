<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Solution extends Model
{
    use HasFactory;

    protected $fillable = [
        'case_id',
        'culprit_character_id',
        'correct_motive_option_id',
        'explanation',
    ];

    public function caseFile(): BelongsTo
    {
        return $this->belongsTo(CaseFile::class, 'case_id');
    }

    public function culprit(): BelongsTo
    {
        return $this->belongsTo(Character::class, 'culprit_character_id');
    }

    public function correctMotive(): BelongsTo
    {
        return $this->belongsTo(MotiveOption::class, 'correct_motive_option_id');
    }

    public function evidences(): HasMany
    {
        return $this->hasMany(SolutionEvidence::class);
    }
}