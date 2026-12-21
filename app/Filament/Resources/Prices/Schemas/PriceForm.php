<?php

namespace App\Filament\Resources\Prices\Schemas;

use App\Models\Price;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PriceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('group')->label('Группа')->required()->default('Процедуры')
                ->datalist(fn () => Price::query()->distinct()->pluck('group')->all()),
            TextInput::make('title')->label('Название процедуры')->required()->maxLength(255),
            TextInput::make('duration')->label('Продолжительность')->maxLength(255),
            TextInput::make('price')->label('Цена')->required()->maxLength(255)
                ->helperText('Можно текстом: «3 500», «от 2 000», «по запросу»'),
            TextInput::make('sort_order')->label('Порядок')->numeric()->default(0),
        ]);
    }
}
