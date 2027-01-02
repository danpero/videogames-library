<?php

namespace Database\Seeders;

use App\Models\Platform;
use Illuminate\Database\Seeder;

class PlatformSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $platforms = [
            'PlayStation' => 'playstation',
            'PlayStation 2' => 'playstation-2',
            'PlayStation 3' => 'playstation-3',
            'PlayStation 4' => 'playstation-4',
            'PlayStation 5' => 'playstation-5',
            'PSP' => 'psp',
            'PlayStation Vita' => 'playstation-vita',

            'Nintendo Entertainment System' => 'nes',
            'Super Nintendo' => 'super-nintendo',
            'Nintendo 64' => 'nintendo-64',
            'Nintendo GameCube' => 'gamecube',
            'Nintendo Wii' => 'wii',
            'Nintendo Wii U' => 'wii-u',
            'Nintendo Switch' => 'nintendo-switch',
            'Nintendo Switch 2' => 'nintendo-switch-2',

            'Game Boy' => 'game-boy',
            'Game Boy Color' => 'game-boy-color',
            'Game Boy Advance' => 'game-boy-advance',
            'Nintendo DS' => 'nintendo-ds',
            'Nintendo DSi' => 'nintendo-dsi',
            'Nintendo 3DS' => 'nintendo-3ds',
            'Nintendo 2DS' => 'nintendo-2ds',

            'Xbox' => 'xbox',
            'Xbox 360' => 'xbox-360',
            'Xbox One' => 'xbox-one',
            'Xbox Series X | S' => 'xbox-series-xs',

            'Master System' => 'master-system',
            'Mega Drive' => 'mega-drive',
            'Sega Saturn' => 'sega-saturn',
            'Dreamcast' => 'dreamcast',
            'Game Gear' => 'game-gear',

            'Atari 2600' => 'atari-2600',
            'Atari 7800' => 'atari-7800',
            'Atari Lynx' => 'atari-lynx',
            'Atari Jaguar' => 'atari-jaguar',

            'PC' => 'pc',
            'macOS' => 'macos',
            'Steam Deck' => 'steam-deck',
            'Android' => 'android',
            'iOS' => 'ios',
        ];

        foreach ($platforms as $name => $slug) {
            Platform::firstOrCreate(
                ['name' => $name],
                ['slug' => $slug],
            );
        }
    }
}
