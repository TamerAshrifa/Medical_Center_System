<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

/**
 * For models that have a boolean `is_active` column (Admin, Doctor, MedicalRecordAccess).
 */
trait HasActiveState
{
    /**
     * Only the active records, e.g. Doctor::active()->get().
     * The column is qualified, so the scope is safe to use together with joins.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where($this->qualifyColumn('is_active'), true);
    }
}
