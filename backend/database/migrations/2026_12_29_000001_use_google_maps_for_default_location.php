<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const URLS = [
        'map_embed_url' => [
            'https://www.openstreetmap.org/export/embed.html?bbox=85.2740%2C27.6740%2C85.3740%2C27.7540&layer=mapnik',
            'https://www.google.com/maps?q=Kathmandu%2C%20Nepal&z=13&output=embed',
        ],
        'map_directions_url' => [
            'https://www.openstreetmap.org/search?query=Kathmandu%2C%20Nepal',
            'https://www.google.com/maps/dir/?api=1&destination=Kathmandu%2C%20Nepal',
        ],
    ];

    public function up(): void
    {
        foreach (self::URLS as $key => [$oldUrl, $newUrl]) {
            DB::table('settings')->where('key', $key)->where('value', $oldUrl)
                ->update(['value' => $newUrl]);
        }
    }

    public function down(): void
    {
        foreach (self::URLS as $key => [$oldUrl, $newUrl]) {
            DB::table('settings')->where('key', $key)->where('value', $newUrl)
                ->update(['value' => $oldUrl]);
        }
    }
};
