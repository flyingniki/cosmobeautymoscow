<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Price;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

#[Signature('legacy:import')]
#[Description('Import procedures and prices from the old MySQL database (LEGACY_DB_* in .env)')]
class ImportLegacy extends Command
{
    // Old procedure table => [slug, folder in public/images]
    private const TABLES = [
        'electro' => 'electro', 'mesohead' => 'mesohead', 'mesobody' => 'mesobody', 'biorev' => 'biorev',
        'lpg' => 'lpg', 'facemassage' => 'facemassage', 'faceclean' => 'faceclean', 'peeling' => 'peeling',
        'eyebrow' => 'eyebrow', 'laser' => 'laser', 'guinot' => 'guinot',
    ];

    public function handle(): int
    {
        $legacy = DB::connection('legacy');

        foreach (self::TABLES as $slug => $folder) {
            $category = Category::where('slug', $slug)->first();

            if (! $category) {
                $this->warn("Category {$slug} not found, run db:seed first.");

                continue;
            }

            $rows = $legacy->table($slug)->orderBy('id')->get();
            $category->procedures()->delete();

            foreach ($rows as $i => $row) {
                $category->procedures()->create([
                    'title' => $row->title,
                    'description' => $row->description,
                    'image' => $row->image ? "images/{$folder}/{$row->image}" : null,
                    'sort_order' => $i,
                ]);
            }

            $contra = $rows->pluck('contraindications')->filter()->implode('');

            if ($contra !== '') {
                $category->update(['contraindications' => $contra]);
            }

            $this->info("{$slug}: {$rows->count()} procedures");
        }

        Price::query()->delete();
        $order = 0;

        foreach (['price' => 'Процедуры', 'price_laser' => 'Лазерная диодная эпиляция'] as $table => $group) {
            foreach ($legacy->table($table)->orderBy('id')->get() as $row) {
                Price::create([
                    'group' => $group,
                    'title' => $row->procedure_title,
                    'duration' => $row->time ?? null,
                    'price' => (string) $row->price,
                    'sort_order' => $order++,
                ]);
            }
        }

        $this->info("Prices: {$order}");

        return self::SUCCESS;
    }
}
