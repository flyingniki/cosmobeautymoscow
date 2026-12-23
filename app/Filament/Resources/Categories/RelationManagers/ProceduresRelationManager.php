<?php

namespace App\Filament\Resources\Categories\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProceduresRelationManager extends RelationManager
{
    protected static string $relationship = 'procedures';

    protected static ?string $title = 'Процедуры';

    protected static ?string $modelLabel = 'процедура';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->label('Название')->required()->maxLength(255)->columnSpanFull(),
            RichEditor::make('description')->label('Описание')
                ->helperText('Используйте панель форматирования над полем — оформление сохранится.')
                ->columnSpanFull(),
            FileUpload::make('image')->label('Фото')->image()->disk('site')->directory('images/uploads')
                ->imageEditor()->maxSize(4096),
            TextInput::make('sort_order')->label('Порядок')->numeric()->default(0),
            Toggle::make('is_published')->label('Показывать на сайте')->default(true),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                ImageColumn::make('image')->label('Фото')->disk('site')->square(),
                TextColumn::make('title')->label('Название')->searchable(),
                IconColumn::make('is_published')->label('На сайте')->boolean(),
            ])
            ->emptyStateHeading('Процедур пока нет')
            ->emptyStateDescription('Добавьте первую процедуру, чтобы она появилась на странице раздела.')
            ->headerActions([CreateAction::make()])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
