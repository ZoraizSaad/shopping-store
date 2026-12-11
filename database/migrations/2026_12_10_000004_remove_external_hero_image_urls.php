<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('hero_settings')
            ->where(function ($query) {
                $query->where('image', 'like', 'http://%')
                    ->orWhere('image', 'like', 'https://%');
            })
            ->update(['image' => null]);
    }

    public function down(): void
    {
        // External hero image URLs are intentionally removed.
    }
};
