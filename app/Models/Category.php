<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title', 'slug', 'image', 'intro', 'contraindications', 'meta_title', 'meta_description', 'sort_order', 'is_published'])]
class Category extends Model
{
    use HasImageUrl;

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function procedures(): HasMany
    {
        return $this->hasMany(Procedure::class)->orderBy('sort_order')->orderBy('id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order')->orderBy('id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
