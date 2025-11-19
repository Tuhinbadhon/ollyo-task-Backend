<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PresetSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('presets')->insert([
            [
                'id' => 1,
                'name' => 'Morning Lights',
                'devices' => json_encode([
                    ['id' => 1, 'type' => 'light', 'name' => 'light-light-1763316687946', 'settings' => ['power' => true, 'brightness' => 70, 'color' => '#FFFACD']],
                    ['id' => 2, 'type' => 'light', 'name' => 'light-light-1763316687947', 'settings' => ['power' => false, 'brightness' => 30, 'color' => '#FFFFFF']],
                ]),
            ],
            [
                'id' => 2,
                'name' => 'Evening Lights',
                'devices' => json_encode([
                    ['id' => 1, 'type' => 'light', 'name' => 'light-light-1763316687946', 'settings' => ['power' => false, 'brightness' => 10, 'color' => '#FFFACD']],
                ]),
            ],
        ]);
    }
}
