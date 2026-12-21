<?php

namespace App\Filament\Resources\Bookings\Schemas;

use App\Models\Booking;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BookingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Имя')->required()->maxLength(255),
            TextInput::make('phone')->label('Телефон')->tel()->required(),
            Select::make('category_id')->label('Процедура')->relationship('category', 'title'),
            Select::make('status')->label('Статус')->options(Booking::STATUSES)->required(),
            Textarea::make('message')->label('Комментарий')->columnSpanFull(),
        ]);
    }
}
