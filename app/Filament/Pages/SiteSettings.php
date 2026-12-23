<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class SiteSettings extends Page
{
    protected static ?string $navigationLabel = 'Настройки сайта';

    protected static ?string $title = 'Настройки сайта';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?int $navigationSort = 100;

    protected string $view = 'filament.pages.site-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(Setting::current()->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        $image = fn (string $name, string $label) => FileUpload::make($name)->label($label)->image()
            ->disk('site')->directory('images/uploads')->imageEditor()->maxSize(4096);
        $richText = fn (string $name, string $label) => RichEditor::make($name)->label($label)
            ->helperText('Используйте панель форматирования над полем — оформление сохранится.');

        return $schema->statePath('data')->components([
            Section::make('Общее')->columns(2)->schema([
                TextInput::make('site_name')->label('Название сайта')->required()->maxLength(255),
                $image('logo', 'Логотип (круглое фото в шапке)'),
                Textarea::make('meta_description')->label('Описание сайта по умолчанию (SEO)')->rows(2)->maxLength(255)->columnSpanFull(),
            ]),
            Section::make('Контакты')->columns(2)->schema([
                TextInput::make('phone')->label('Телефон для ссылки')->required()->helperText('Формат +79153401720'),
                TextInput::make('phone_display')->label('Телефон для показа')->required()->helperText('Например: +7 915 340 17 20'),
                TextInput::make('telegram')->label('Ссылка Telegram')->url(),
                TextInput::make('max')->label('Ссылка MAX')->url(),
                TextInput::make('whatsapp')->label('Ссылка WhatsApp')->url(),
                TextInput::make('instagram')->label('Ссылка Instagram')->url(),
                TextInput::make('instagram_handle')->label('Имя в Instagram')->helperText('Например: @elza.cosmetolog'),
            ]),
            Section::make('Адреса и карты')->schema([
                Repeater::make('locations')->label('Адреса')->hiddenLabel()->addActionLabel('Добавить адрес')
                    ->itemLabel(fn (array $state) => $state['title'] ?? null)->columns(2)->schema([
                        TextInput::make('title')->label('Название')->required(),
                        TextInput::make('address')->label('Адрес')->required(),
                        TextInput::make('map')->label('Ссылка для встраивания карты (src из кода iframe)')
                            ->url()->columnSpanFull(),
                    ]),
            ]),
            Section::make('Главная: первый экран')->columns(2)->schema([
                TextInput::make('hero_eyebrow')->label('Надпись над заголовком'),
                $image('hero_image', 'Главное фото'),
                Textarea::make('hero_title')->label('Заголовок')->rows(2)->helperText('Перенос строки сохраняется'),
                $richText('hero_text', 'Текст под заголовком'),
            ]),
            Section::make('Главная: блок процедур')->columns(2)->schema([
                TextInput::make('procedures_title')->label('Заголовок'),
                $richText('procedures_text', 'Текст'),
            ]),
            Section::make('Главная: преимущества')->schema([
                TextInput::make('advantages_title')->label('Заголовок блока'),
                Repeater::make('advantages')->label('Преимущества')->addActionLabel('Добавить преимущество')
                    ->itemLabel(fn (array $state) => $state['title'] ?? null)->reorderable()->schema([
                        TextInput::make('title')->label('Заголовок')->required(),
                        $richText('text', 'Текст')->required(),
                    ]),
            ]),
            Section::make('Форма записи и подвал')->columns(2)->schema([
                TextInput::make('booking_title')->label('Заголовок формы записи'),
                $richText('booking_text', 'Текст под заголовком формы'),
                $richText('footer_text', 'Текст в подвале')->columnSpanFull(),
            ]),
        ]);
    }

    public function save(): void
    {
        Setting::current()->update($this->form->getState());

        Notification::make()->title('Сохранено')->success()->send();
    }
}
