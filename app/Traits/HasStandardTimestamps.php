<?php

namespace App\Traits;

/**
 * Serializes `created_at` / `updated_at` as "Y-m-d H:i:s" (the format used by the whole API).
 *
 * It is a trait (not a base model) so that it also works for User, which extends Authenticatable.
 * The casts are merged through Laravel's trait initializer, so a model can still declare its own
 * casts() method for its other attributes.
 */
trait HasStandardTimestamps
{
    public function initializeHasStandardTimestamps(): void
    {
        $this->mergeCasts([
            'created_at' => 'datetime:Y-m-d H:i:s',
            'updated_at' => 'datetime:Y-m-d H:i:s',
        ]);
    }
}
