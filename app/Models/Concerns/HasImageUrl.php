<?php

namespace App\Models\Concerns;

trait HasImageUrl
{
    // Image paths are relative to public/ (seeded: images/..., uploaded: images/uploads/...).
    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset($this->image) : null;
    }
}
