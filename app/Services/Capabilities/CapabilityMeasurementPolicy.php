<?php

namespace App\Services\Capabilities;

use App\Enums\MaterialContext;
use App\Models\MainDiagnosis;
use App\Models\Material;

/**
 * Which materials the capability measurement reads (NM-12): only the text of
 * the Képességek step of a main diagnosis, while the measurement is on
 * globally and for the product (MainDiagnosis::measuresCapabilities). Not a
 * mirror, an admin upload, an occasion or a dictation: capabilities are
 * measured on their own step, not from the Értéktükör (Trello #89).
 */
class CapabilityMeasurementPolicy
{
    public function appliesTo(Material $material): bool
    {
        if ($material->context !== MaterialContext::CapabilityStory || $material->parent_diagnosis_id === null) {
            return false;
        }

        $main = MainDiagnosis::query()->where('diagnosis_id', $material->parent_diagnosis_id)->first();

        return (bool) $main?->measuresCapabilities();
    }
}
