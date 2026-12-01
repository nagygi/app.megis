<?php

namespace App\Services\MainDiagnoses;

use App\Enums\DiagnosisStep;

/**
 * One step on V1 / T2: done, read-only, and its estimated minutes (23 · 23.1).
 * "awaiting" names the other leaders whose approval of the organization
 * values or the brand base is still missing (08 · 8.6).
 */
final readonly class StepState
{
    /**
     * @param  list<string>  $awaiting
     */
    public function __construct(
        public DiagnosisStep $step,
        public bool $done,
        public bool $readonly,
        public int $minutes,
        public array $awaiting = [],
    ) {}
}
