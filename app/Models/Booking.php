<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['name', 'phone', 'category_id', 'message', 'status'])]
class Booking extends Model
{
    public const STATUSES = [
        'new' => 'Новая',
        'confirmed' => 'Подтверждена',
        'done' => 'Выполнена',
        'cancelled' => 'Отменена',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
