<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Clue extends Model
{
    use HasFactory;

    protected $fillable = [
        'case_id',
        'code',
        'title',
        'description',
        'requires_clue_id',
        'sort_order',
    ];

    public function caseFile(): BelongsTo
    {
        return $this->belongsTo(CaseFile::class, 'case_id');
    }

    public function prerequisite(): BelongsTo
    {
        return $this->belongsTo(Clue::class, 'requires_clue_id');
    }

    public function dependentClues(): HasMany
    {
        return $this->hasMany(Clue::class, 'requires_clue_id');
    }
}