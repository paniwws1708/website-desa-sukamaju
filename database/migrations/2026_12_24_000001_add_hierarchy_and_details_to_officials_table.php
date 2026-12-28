<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('officials', function (Blueprint $table) {
            if (! Schema::hasColumn('officials', 'parent_id')) {
                $table->foreignId('parent_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('officials')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('officials', 'tugas_fungsi')) {
                $table->text('tugas_fungsi')->nullable()->after('urutan');
            }

            if (! Schema::hasColumn('officials', 'profil_singkat')) {
                $table->text('profil_singkat')->nullable()->after('tugas_fungsi');
            }

            if (! Schema::hasColumn('officials', 'masa_jabatan')) {
                $table->string('masa_jabatan', 100)->nullable()->after('profil_singkat');
            }

            if (! Schema::hasColumn('officials', 'pendidikan')) {
                $table->string('pendidikan', 150)->nullable()->after('masa_jabatan');
            }

            if (! Schema::hasColumn('officials', 'kontak_publik')) {
                $table->string('kontak_publik', 150)->nullable()->after('pendidikan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('officials', function (Blueprint $table) {
            if (Schema::hasColumn('officials', 'parent_id')) {
                $table->dropConstrainedForeignId('parent_id');
            }

            $columns = array_values(array_filter([
                Schema::hasColumn('officials', 'tugas_fungsi') ? 'tugas_fungsi' : null,
                Schema::hasColumn('officials', 'profil_singkat') ? 'profil_singkat' : null,
                Schema::hasColumn('officials', 'masa_jabatan') ? 'masa_jabatan' : null,
                Schema::hasColumn('officials', 'pendidikan') ? 'pendidikan' : null,
                Schema::hasColumn('officials', 'kontak_publik') ? 'kontak_publik' : null,
            ]));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
