<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB, Schema};

return new class extends Migration {
    public function up(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            $table->string('badge', 60)->nullable();
            $table->string('highlight', 150)->nullable();
            $table->string('button_label', 60)->nullable();
        });
        $setting = DB::table('store_settings')->where('id', 1)->first();
        DB::table('banners')->update(['sort_order' => DB::raw('CASE WHEN sort_order < 10000 THEN sort_order + 1 ELSE sort_order END')]);
        DB::table('banners')->insert([
            'title' => 'Merchandise', 'highlight' => 'SMK TI Airlangga', 'badge' => 'Official Store',
            'description' => 'Jelajahi pakaian dan aksesori dari '.($setting->school_name ?? 'SMK TI Airlangga Samarinda').'.',
            'image_path' => 'defaults/merchandise-banner.webp', 'link' => '#etalase', 'button_label' => 'Belanja sekarang',
            'sort_order' => 0, 'is_active' => true, 'created_at' => now(), 'updated_at' => now(),
        ]);
    }
    public function down(): void
    {
        DB::table('banners')->where('image_path', 'defaults/merchandise-banner.webp')->delete();
        Schema::table('banners', fn (Blueprint $table) => $table->dropColumn(['badge', 'highlight', 'button_label']));
    }
};
