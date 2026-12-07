<?php

namespace Database\Seeders;

use App\Helpers\SettingHelper;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        if (config('database.default') === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
            Setting::query()->delete();
            DB::statement("DELETE FROM sqlite_sequence WHERE name='settings'");
            DB::statement('PRAGMA foreign_keys = ON;');
        }

        if (config('database.default') === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            Setting::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        if (in_array(config('database.default'), ['pgsql', 'sqlsrv'], true)) {
            Setting::truncate();
        }

        $themeOptions = [];

        foreach (SettingHelper::themeOptions() as $groupName => $groupOptions) {
            $themeOptions[] = [
                'name' => $groupName,
                'options' => array_map(
                    fn ($value) => ['value' => $value],
                    $groupOptions
                ),
            ];
        }

        Setting::factory()->state([
            'name'          => SettingHelper::NAME_THEME_SETTING,
            'options'          => $themeOptions,
        ])->create();

        Setting::factory()->state([
            'name'          => SettingHelper::NAME_GOOGLE_SEO_SETTING,
            'options'          => array_map(
                fn ($value) => ['value' => $value],
                SettingHelper::googleSEOOptions()
            ),
        ])->create();
    }
}
