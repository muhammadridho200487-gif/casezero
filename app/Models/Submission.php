<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'investigation_id',
        'selected_culprit_id',
        'selected_motive_option_id',
        'score',
        'correct_evidence_count',
        'wrong_evidence_count',
        'hints_used',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'score' => 'integer',
            'correct_evidence_count' => 'integer',
            'wrong_evidence_count' => 'integer',
            'hints_used' => 'integer',
            'submitted_at' => 'datetime',
        ];
    }

    public function investigation(): BelongsTo
    {
        return $this->belongsTo(Investigation::class);
    }

    public function selectedCulprit(): BelongsTo
    {
        return $this->belongsTo(Character::class, 'selected_culprit_id');
    }

    public function selectedMotive(): BelongsTo
    {
        return $this->belongsTo(MotiveOption::class, 'selected_motive_option_id');
    }

    public function selectedEvidences(): HasMany
    {
        return $this->hasMany(SubmissionEvidence::class);
    }
}