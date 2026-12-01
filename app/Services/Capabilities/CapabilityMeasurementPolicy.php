<?php

namespace App\Services\Capabilities;

use App\Enums\MaterialContext;
use App\Models\MainDiagnosis;
use App\Models\Material;

/**
 * Which materials the capability measurement reads (NM-12): every material
 * of a main diagnosis (Teljes, Snapshot) and an admin upload, by the switches
 * of config/megis.php and config/diagnosis.php. Not the public mirror, a
 * dictation, an occasion outside a diagnosis, and by default not a signed-in
 * mirror outside a main diagnosis either: nobody told situations for it.
 */
class CapabilityMeasurementPolicy
{
    public function appliesTo(Material $material): bool
    {
        if (! config('megis.capabilities.measurement.enabled') || $material->organization_id === null) {
            return false;
        }

        // A client's answer is not read for capabilities yet (35 · 35.7).
        if (in_array($material->context, [MaterialContext::PublicMirror, MaterialContext::Dictation, MaterialContext::ExternalClient], true)) {
            return false;
        }

        if ($material->parent_diagnosis_id !== null) {
            $main = MainDiagnosis::query()->where('diagnosis_id', $material->parent_diagnosis_id)->first();

            return $main === null || (bool) config('diagnosis.products.'.$main->product_key.'.capability_measurement', true);
        }

        return match ($material->context) {
            MaterialContext::Mirror => (bool) config('megis.capabilities.measurement.plain_mirrors'),
            MaterialContext::AdminUpload => (bool) config('megis.capabilities.measurement.plain_diagnoses'),
            default => false,
        };
    }
}
