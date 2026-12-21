<?php

namespace App\Services;

use App\Models\Investigation;
use App\Models\Solution;

class InvestigationScoringService
{
    public function calculate(
        Investigation $investigation,
        Solution $solution,
        int $culpritId,
        int $motiveId,
        array $evidenceIds
    ): array {
        $culpritCorrect = $culpritId === (int) $solution->culprit_character_id;

        $motiveCorrect = $motiveId === (int) $solution->correct_motive_option_id;

        $keyEvidenceIds = $solution->evidences()
            ->pluck('evidence_id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->all();

        $selectedIds = array_map('intval', $evidenceIds);

        $correctIds = array_intersect($selectedIds, $keyEvidenceIds);

        $correctCount = count($correctIds);
        $wrongCount = count($selectedIds) - $correctCount;

        $culpritScore = $culpritCorrect ? 40 : 0;
        $motiveScore = $motiveCorrect ? 25 : 0;

        $evidenceScore = count($keyEvidenceIds) > 0
            ? (int) round(
                25 * max(0, $correctCount - $wrongCount)
                / count($keyEvidenceIds)
            )
            : 0;

        $hintScore = $culpritCorrect
            ? max(0, 10 - ((int) $investigation->hints_used * 3))
            : 0;

        $total = min(
            100,
            $culpritScore + $motiveScore + $evidenceScore + $hintScore
        );

        return [
            'score' => $total,
            'correct_evidence_count' => $correctCount,
            'wrong_evidence_count' => $wrongCount,
            'correct_evidence_ids' => $correctIds,
        ];
    }
}