<?php

namespace Database\Seeders;

use App\Models\OptionGroup;
use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/** Стартовое наполнение: 8 антенн по фото и параметры конфигуратора. Названия и цены — заглушки, правятся в админке. */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::current();

        $img = function (int $n): string {
            $path = "products/seed-{$n}.webp";
            Storage::disk('public')->put($path, file_get_contents(__DIR__."/images/{$n}.webp"));

            return $path;
        };

        $products = [
            ['Yagi 9 латунь', 'yagi-9-brass', 'yagi', 1, [8], 9, 12.8, '35–40°', 1950, [1600, 1800, 2000, 2200, 2400, 2600, 2800]],
            ['Yagi 10 латунь', 'yagi-10-brass', 'yagi', 6, [], 10, 13.5, '32–36°', 2150, [2200, 2400, 2600]],
            ['Yagi 4 компакт', 'yagi-4-compact', 'yagi', 10, [], 4, 8, '60–65°', 1200, [900, 1200, 1300]],
            ['Yagi 4 широкая', 'yagi-4-wide', 'yagi', 7, [], 4, 8.5, '55–60°', 1400, [433, 868, 915]],
            ['Yagi 9 алюминий', 'yagi-9-alu', 'yagi', 4, [], 9, 12, '38–42°', 1700, [900, 1200, 1300]],
            ['Yagi 12 алюминий', 'yagi-12-alu', 'yagi', 5, [], 12, 14.5, '28–32°', 2400, [1200, 1300, 1500]],
            ['Логопериодическая', 'lpda', 'lpda', 3, [], null, 7, '60–70°', 1600, [700, 6000]],
            ['Штыревая всенаправленная', 'omni-whip', 'omni', 2, [9], null, 3, '360°', 450, [900, 1200, 2400, 5800]],
        ];
        foreach ($products as $i => [$name, $slug, $type, $main, $extra, $el, $gain, $beam, $price, $freqs]) {
            Product::updateOrCreate(['slug' => $slug], [
                'name' => $name, 'type' => $type, 'image' => $img($main),
                'gallery' => array_map($img, $extra), 'elements' => $el, 'gain' => $gain, 'beam' => $beam,
                'base_price' => $price, 'frequencies' => $freqs, 'is_active' => true, 'sort' => $i,
            ]);
        }

        $groups = [
            ['connector', 'Разъём', [['SMA', 'SMA', 0, [], true], ['RPS', 'RP-SMA', 0, ['316D'], false]]],
            ['cable', 'Кабель', [['316', 'RG316', 0, [], true], ['316D', 'RG316D (двойной экран)', 120, ['RPS'], false]]],
            ['pigtail', 'Пигтейл', [['35', '35 см', 0, [], true], ['50', '50 см', 60, [], false], ['100', '100 см', 180, [], false]]],
            ['mount', 'Крепление', [['K', 'На мачту', 0, [], true], ['T', 'С регулировкой наклона', 250, [], false], ['N', 'Без крепления', -100, [], false]]],
        ];
        foreach ($groups as $gi => [$key, $title, $values]) {
            $g = OptionGroup::updateOrCreate(['key' => $key], ['title' => $title, 'sort' => $gi]);
            foreach ($values as $vi => [$code, $label, $delta, $excl, $def]) {
                $g->values()->updateOrCreate(['code' => $code], [
                    'label' => $label, 'price_delta' => $delta, 'excludes' => $excl, 'is_default' => $def, 'is_active' => true, 'sort' => $vi,
                ]);
            }
        }
    }
}
