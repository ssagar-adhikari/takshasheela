<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const OLD_URL = 'https://www.google.com/maps?q=Kathmandu%2C%20Nepal&z=13&output=embed';

    private const NEW_URL = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14130.859891299282!2d85.3245952!3d27.695203000000003!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb19ac77807aef%3A0xd0bf3c702c1f85ef!2sBhadrakali%20Temple!5e0!3m2!1sen!2snp!4v1798521620341!5m2!1sen!2snp';

    public function up(): void
    {
        DB::table('settings')->where('key', 'map_embed_url')->where('value', self::OLD_URL)
            ->update(['value' => self::NEW_URL]);
    }

    public function down(): void
    {
        DB::table('settings')->where('key', 'map_embed_url')->where('value', self::NEW_URL)
            ->update(['value' => self::OLD_URL]);
    }
};
