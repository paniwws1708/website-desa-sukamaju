<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            if (! Schema::hasColumn('settings', 'peta_embed_url')) {
                $table->string('peta_embed_url', 1000)->nullable()->after('link_peta');
            }

            if (! Schema::hasColumn('settings', 'facebook_url')) {
                $table->string('facebook_url', 500)->nullable()->after('peta_embed_url');
            }

            if (! Schema::hasColumn('settings', 'instagram_url')) {
                $table->string('instagram_url', 500)->nullable()->after('facebook_url');
            }
        });

        if (! Schema::hasTable('feedback_messages')) {
            Schema::create('feedback_messages', function (Blueprint $table) {
                $table->id();
                $table->string('nama', 80);
                $table->string('email', 120)->nullable();
                $table->string('telepon', 20)->nullable();
                $table->text('pesan');
                $table->boolean('sudah_dibaca')->default(false)->index();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('feedback_messages');

        Schema::table('settings', function (Blueprint $table) {
            $columns = array_values(array_filter([
                Schema::hasColumn('settings', 'peta_embed_url') ? 'peta_embed_url' : null,
                Schema::hasColumn('settings', 'facebook_url') ? 'facebook_url' : null,
                Schema::hasColumn('settings', 'instagram_url') ? 'instagram_url' : null,
            ]));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
