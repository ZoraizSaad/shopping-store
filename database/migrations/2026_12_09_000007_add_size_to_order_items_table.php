<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            if (! Schema::hasColumn('order_items', 'size_id')) {
                $table->foreignId('size_id')
                    ->nullable()
                    ->after('product_id')
                    ->constrained('product_sizes')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('order_items', 'size')) {
                $table->string('size', 50)->nullable()->after('product_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('size_id');
            $table->dropColumn('size');
        });
    }
};
