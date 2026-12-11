<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_settings', function (Blueprint $table) {
            $table->id();
            $table->decimal('free_delivery_threshold', 10, 2)->default(5000);
            $table->timestamps();
        });

        $threshold = Schema::hasTable('settings')
            ? DB::table('settings')->where('key', 'free_delivery_threshold')->value('value')
            : null;

        DB::table('store_settings')->insert([
            'free_delivery_threshold' => $threshold ?? 5000,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Schema::dropIfExists('settings');
    }

    public function down(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        $threshold = Schema::hasTable('store_settings')
            ? DB::table('store_settings')->value('free_delivery_threshold')
            : null;

        if ($threshold !== null) {
            DB::table('settings')->insert([
                'key' => 'free_delivery_threshold',
                'value' => (string) $threshold,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        Schema::dropIfExists('store_settings');
    }
};
