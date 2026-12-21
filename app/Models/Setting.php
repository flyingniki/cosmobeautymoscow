<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasImageUrl;

    protected $guarded = [];

    protected function casts(): array
    {
        return ['locations' => 'array', 'advantages' => 'array'];
    }

    // The single settings row; created from config/site.php defaults on first use.
    public static function current(): static
    {
        return app('site');
    }

    public static function makeDefault(): static
    {
        return static::firstOrCreate([], config('site.defaults'));
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? asset($this->logo) : null;
    }

    public function getHeroImageUrlAttribute(): ?string
    {
        return $this->hero_image ? asset($this->hero_image) : null;
    }
}
