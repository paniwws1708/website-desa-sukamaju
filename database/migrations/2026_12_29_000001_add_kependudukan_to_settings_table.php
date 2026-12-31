<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            if (! Schema::hasColumn('settings', 'jumlah_laki')) {
                $table->unsignedInteger('jumlah_laki')->nullable()->after('statistik');
            }

            if (! Schema::hasColumn('settings', 'jumlah_perempuan')) {
                $table->unsignedInteger('jumlah_perempuan')->nullable()->after('jumlah_laki');
            }

            if (! Schema::hasColumn('settings', 'jumlah_kk')) {
                $table->unsignedInteger('jumlah_kk')->nullable()->after('jumlah_perempuan');
            }

            if (! Schema::hasColumn('settings', 'jumlah_rt')) {
                $table->unsignedInteger('jumlah_rt')->nullable()->after('jumlah_kk');
            }
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $columns = array_values(array_filter([
                Schema::hasColumn('settings', 'jumlah_laki') ? 'jumlah_laki' : null,
                Schema::hasColumn('settings', 'jumlah_perempuan') ? 'jumlah_perempuan' : null,
                Schema::hasColumn('settings', 'jumlah_kk') ? 'jumlah_kk' : null,
                Schema::hasColumn('settings', 'jumlah_rt') ? 'jumlah_rt' : null,
            ]));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
