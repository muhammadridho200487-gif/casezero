<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Investigation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'case_id',
        'status',
        'notes',
        'hints_used',
        'started_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'hints_used' => 'integer',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function caseFile(): BelongsTo
    {
        return $this->belongsTo(CaseFile::class, 'case_id');
    }

    public function discoveries(): HasMany
    {
        return $this->hasMany(InvestigationDiscovery::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }
}