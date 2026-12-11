<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The old key-value keys used for the homepage hero.
     *
     * @var array<int, string>
     */
    private array $legacyKeys = [
        'hero_badge',
        'hero_title',
        'hero_title_accent',
        'hero_description',
        'hero_primary_label',
        'hero_primary_url',
        'hero_secondary_label',
        'hero_secondary_auth_label',
        'hero_trust_1',
        'hero_trust_2',
        'hero_image',
    ];

    public function up(): void
    {
        Schema::create('hero_settings', function (Blueprint $table) {
            $table->id();
            $table->string('badge')->default('New arrivals just landed');
            $table->string('title')->default('Shop the latest.');
            $table->string('title_accent')->nullable();
            $table->text('description')->nullable();
            $table->string('primary_label')->default('Shop Now');
            $table->string('primary_url')->default('/shop');
            $table->string('secondary_label')->default('Create an account');
            $table->string('secondary_auth_label')->default('Go to Dashboard');
            $table->string('trust_1')->nullable();
            $table->string('trust_2')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });

        $stored = Schema::hasTable('settings')
            ? DB::table('settings')->whereIn('key', $this->legacyKeys)->pluck('value', 'key')
            : collect();

        DB::table('hero_settings')->insert([
            'badge' => $stored->get('hero_badge') ?? 'New arrivals just landed',
            'title' => $stored->get('hero_title') ?? 'Shop the latest.',
            'title_accent' => $stored->get('hero_title_accent') ?? 'Love what you find.',
            'description' => $stored->get('hero_description') ?? "Discover quality products at prices you'll love.",
            'primary_label' => $stored->get('hero_primary_label') ?? 'Shop Now',
            'primary_url' => $stored->get('hero_primary_url') ?? '/shop',
            'secondary_label' => $stored->get('hero_secondary_label') ?? 'Create an account',
            'secondary_auth_label' => $stored->get('hero_secondary_auth_label') ?? 'Go to Dashboard',
            'trust_1' => $stored->get('hero_trust_1') ?? 'Secure checkout',
            'trust_2' => $stored->get('hero_trust_2') ?? 'Easy returns',
            'image' => $stored->get('hero_image'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if (Schema::hasTable('settings')) {
            DB::table('settings')->whereIn('key', $this->legacyKeys)->delete();
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('hero_settings') && Schema::hasTable('settings')) {
            $hero = DB::table('hero_settings')->first();

            if ($hero) {
                $legacyValues = [
                    'hero_badge' => $hero->badge,
                    'hero_title' => $hero->title,
                    'hero_title_accent' => $hero->title_accent,
                    'hero_description' => $hero->description,
                    'hero_primary_label' => $hero->primary_label,
                    'hero_primary_url' => $hero->primary_url,
                    'hero_secondary_label' => $hero->secondary_label,
                    'hero_secondary_auth_label' => $hero->secondary_auth_label,
                    'hero_trust_1' => $hero->trust_1,
                    'hero_trust_2' => $hero->trust_2,
                    'hero_image' => $hero->image,
                ];

                foreach ($legacyValues as $key => $value) {
                    DB::table('settings')->updateOrInsert(
                        ['key' => $key],
                        ['value' => $value, 'created_at' => now(), 'updated_at' => now()],
                    );
                }
            }
        }

        Schema::dropIfExists('hero_settings');
    }
};
