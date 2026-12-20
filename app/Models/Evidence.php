<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Evidence extends Model
{
    use HasFactory;

    protected $table = 'evidences';

    protected $fillable = [
        'case_id',
        'code',
        'title',
        'type',
        'summary',
        'description',
        'file_path',
        'unlock_hint',
        'requires_evidence_id',
        'sort_order',
    ];

    public function caseFile(): BelongsTo
    {
        return $this->belongsTo(CaseFile::class, 'case_id');
    }

    public function prerequisite(): BelongsTo
    {
        return $this->belongsTo(Evidence::class, 'requires_evidence_id');
    }

    public function dependentEvidences(): HasMany
    {
        return $this->hasMany(Evidence::class, 'requires_evidence_id');
    }

    public function discoveries(): HasMany
    {
        return $this->hasMany(InvestigationDiscovery::class, 'evidence_id');
    }

    public function submissionSelections(): HasMany
    {
        return $this->hasMany(SubmissionEvidence::class, 'evidence_id');
    }

    public function solutionMappings(): HasMany
    {
        return $this->hasMany(SolutionEvidence::class, 'evidence_id');
    }
}
