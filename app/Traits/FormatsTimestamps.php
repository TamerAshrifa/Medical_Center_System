<?php

namespace App\Traits;

/**
 * For API Resources: one place that defines how created_at / updated_at are presented
 * ("Y-m-d H:i:s", the same format the models serialize them with).
 *
 * Usage inside toArray():
 *     ...$this->timestamps(),                 // 'created_at' + 'updated_at'
 *     'created_at' => $this->createdAt(),     // when only one of them is exposed
 */
trait FormatsTimestamps
{
    protected const TIMESTAMP_FORMAT = 'Y-m-d H:i:s';

    protected function createdAt(): string
    {
        return $this->created_at->format(self::TIMESTAMP_FORMAT);
    }

    protected function updatedAt(): string
    {
        return $this->updated_at->format(self::TIMESTAMP_FORMAT);
    }

    /**
     * @return array{created_at: string, updated_at: string}
     */
    protected function timestamps(): array
    {
        return [
            'created_at' => $this->createdAt(),
            'updated_at' => $this->updatedAt(),
        ];
    }
}
