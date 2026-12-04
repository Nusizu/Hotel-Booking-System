<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Soft delete memakai field `archived` (0 = aktif, 1 = diarsipkan).
 */
trait Archivable
{
    public function scopeActive(Builder $query): Builder
    {
        return $query->where($this->getTable().'.archived', 0);
    }

    public function archive(): bool
    {
        return $this->forceFill(['archived' => 1])->save();
    }
}
