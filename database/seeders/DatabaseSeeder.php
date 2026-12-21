<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Price;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    private const CONTRA = '<p>Беременность и период лактации, онкологические заболевания, воспалительные процессы и повреждения кожи в зоне воздействия, индивидуальная непереносимость компонентов. Точный список противопоказаний уточняйте на бесплатной консультации.</p>';

    public function run(): void
    {
        foreach ($this->categories() as $i => $c) {
            $category = Category::updateOrCreate(['slug' => $c['slug']], [
                'title' => $c['title'],
                'image' => $c['image'],
                'intro' => $c['intro'],
                'meta_title' => $c['meta_title'],
                'meta_description' => $c['intro'],
                'contraindications' => self::CONTRA,
                'sort_order' => $i,
            ]);

            if ($category->procedures()->doesntExist()) {
                foreach ($c['procedures'] as $j => [$title, $image]) {
                    $category->procedures()->create([
                        'title' => $title,
                        'description' => '<p>'.$c['intro'].'</p>',
                        'image' => $image,
                        'sort_order' => $j,
                    ]);
                }
            }

            if (Price::where('group', 'Процедуры')->where('title', $c['title'])->doesntExist()) {
                Price::create([
                    'group' => 'Процедуры',
                    'title' => $c['title'],
                    'duration' => null,
                    'price' => 'по запросу',
                    'sort_order' => $i,
                ]);
            }
        }
    }

    private function categories(): array
    {
        return [
            ['slug' => 'electro', 'title' => 'Электроэпиляция', 'image' => 'images/main/electro_pic.jpg',
                'meta_title' => 'Электроэпиляция любой зоны с любым цветом волос',
                'intro' => 'Удаление волос с помощью электрических разрядов, позволяющее избавиться от волос навсегда.',
                'procedures' => [['Электроэпиляция', 'images/electro/electro.jpg']]],
            ['slug' => 'laser', 'title' => 'Лазерная эпиляция', 'image' => 'images/main/laser_main_pic.jpg',
                'meta_title' => 'Диодная лазерная эпиляция для любых зон, метро Юго-Западная',
                'intro' => 'Комфортная процедура для безболезненного удаления волос по всему телу.',
                'procedures' => [['Диодная лазерная эпиляция', 'images/laser/diod.jpg']]],
            ['slug' => 'peeling', 'title' => 'Пилинги', 'image' => 'images/main/peeling_main_pic.jpg',
                'meta_title' => 'Пилинги лица и тела для решения эстетических проблем',
                'intro' => 'Обновление, омоложение и улучшение качества кожи путем нанесения пилингов с различной кислотностью.',
                'procedures' => [
                    ['B-Phasic Peel', 'images/peeling/b_phasic_peel.jpg'],
                    ['D-Bright', 'images/peeling/d_bright.jpg'],
                    ['ESA BioPeel', 'images/peeling/esabiopeel.jpg'],
                    ['Oenanthe', 'images/peeling/oenanthe.jpg'],
                    ['Карбоновый пилинг', 'images/peeling/peeling_carbon.jpg'],
                    ['Egia', 'images/peeling/peeling_egia.jpg'],
                    ['Rose de Mer', 'images/peeling/rose_de_mer.jpg'],
                    ['Skin Revive', 'images/peeling/skin_revive.jpg'],
                ]],
            ['slug' => 'faceclean', 'title' => 'Чистка лица', 'image' => 'images/main/faceclean_main_pic.jpg',
                'meta_title' => 'Чистка лица',
                'intro' => 'Глубокое очищение кожи лица и подготовка её к дальнейшему уходу.',
                'procedures' => [['Чистка лица', 'images/faceclean/faceclean.jpg']]],
            ['slug' => 'mesohead', 'title' => 'Мезо кожи головы', 'image' => 'images/main/meso_main_pic.jpg',
                'meta_title' => 'Мезотерапия кожи головы для укрепления и роста волос',
                'intro' => 'Лечение выпадения и укрепление волос методом введения в кожу головы витаминов, микроэлементов, пептидов.',
                'procedures' => [['Мезотерапия кожи головы', 'images/mesohead/meso_head.jpg']]],
            ['slug' => 'mesobody', 'title' => 'Мезо по телу', 'image' => 'images/mesobody/mesobody.jpg',
                'meta_title' => 'Мезотерапия тела',
                'intro' => 'Инъекционная коррекция проблемных зон тела.',
                'procedures' => [['Мезотерапия тела', 'images/mesobody/mesobody.jpg']]],
            ['slug' => 'biorev', 'title' => 'Биоревитализация', 'image' => 'images/biorev/biorevitaliz.jpg',
                'meta_title' => 'Биоревитализация лица и тела для омоложения и восстановления кожи',
                'intro' => 'Инъекционная процедура на основе гиалуроновой кислоты для омоложения кожи.',
                'procedures' => [['Биоревитализация', 'images/biorev/biorevitaliz.jpg']]],
            ['slug' => 'lpg', 'title' => 'LPG массаж тела', 'image' => 'images/main/lpg_massage_main.jpg',
                'meta_title' => 'LPG массаж тела',
                'intro' => 'Аппаратный массаж для коррекции фигуры и улучшения состояния кожи.',
                'procedures' => [['LPG массаж тела', 'images/lpg/lpg_massage.jpg']]],
            ['slug' => 'facemassage', 'title' => 'Пластический массаж лица', 'image' => 'images/main/face_massage_main.jpg',
                'meta_title' => 'Пластический массаж лица',
                'intro' => 'Мануальная техника для лифтинга, улучшения тонуса и цвета лица.',
                'procedures' => [['Пластический массаж лица', 'images/facemassage/facemassage.png']]],
            ['slug' => 'eyebrow', 'title' => 'Коррекция и окрашивание бровей', 'image' => 'images/eyebrow/eyebrow.jpeg',
                'meta_title' => 'Коррекция и окрашивание бровей',
                'intro' => 'Придание бровям аккуратной формы и выразительного цвета.',
                'procedures' => [['Коррекция и окрашивание бровей', 'images/eyebrow/eyebrow.jpeg']]],
            ['slug' => 'guinot', 'title' => 'Микротоковая процедура Guinot', 'image' => 'images/guinot/guinot.jpg',
                'meta_title' => 'Микротоковая процедура Guinot',
                'intro' => 'Микротоковая терапия для подтяжки и омоложения кожи.',
                'procedures' => [['Микротоковая процедура Guinot', 'images/guinot/guinot.jpg']]],
        ];
    }
}
