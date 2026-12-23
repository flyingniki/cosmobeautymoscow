<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Раздел')->columns(2)->columnSpanFull()->schema([
                TextInput::make('title')->label('Название')->required()->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, $set, $get) => $get('slug') ?: $set('slug', Str::slug($state))),
                TextInput::make('slug')->label('Адрес (slug)')->required()->unique(ignoreRecord: true)
                    ->alphaDash()->maxLength(255)->helperText('Страница: /procedures/{slug}'),
                FileUpload::make('image')->label('Обложка')->image()->disk('site')->directory('images/uploads')
                    ->imageEditor()->maxSize(4096),
                RichEditor::make('intro')->label('Краткое описание')
                    ->helperText('Используйте панель форматирования над полем — оформление сохранится.'),
                Toggle::make('is_published')->label('Показывать на сайте')->default(true),
                TextInput::make('sort_order')->label('Порядок')->numeric()->default(0),
            ]),
            Section::make('Противопоказания')->columnSpanFull()->collapsed()->schema([
                RichEditor::make('contraindications')->label('Текст')->hiddenLabel()
                    ->helperText('Используйте панель форматирования над полем — оформление сохранится.'),
            ]),
            Section::make('SEO')->columns(2)->columnSpanFull()->collapsed()->schema([
                TextInput::make('meta_title')->label('Заголовок страницы (title)')->maxLength(255),
                TextInput::make('meta_description')->label('Описание (description)')->maxLength(255),
            ]),
        ]);
    }
}
