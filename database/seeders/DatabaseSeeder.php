<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Price;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (Category::exists() || Price::exists()) {
            $this->command?->warn('Каталог или цены уже заполнены; существующие данные сохранены.');

            return;
        }

        $json = file_get_contents(database_path('seeders/site-data.json'));

        if ($json === false) {
            throw new RuntimeException('Не удалось прочитать данные сайта.');
        }

        $data = json_decode($json, true, flags: JSON_THROW_ON_ERROR);

        DB::transaction(function () use ($data): void {
            foreach ($data['categories'] as $category) {
                $procedures = $category['procedures'];
                unset($category['procedures']);
                Category::create($category)->procedures()->createMany($procedures);
            }

            foreach ($data['prices'] as $price) {
                Price::create($price);
            }
        });
    }
}
