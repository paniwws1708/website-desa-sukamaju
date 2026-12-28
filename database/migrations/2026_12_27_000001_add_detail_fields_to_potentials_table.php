<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('potentials', function (Blueprint $table) {
            if (! Schema::hasColumn('potentials', 'slug')) {
                $table->string('slug')->nullable()->unique()->after('judul');
            }

            if (! Schema::hasColumn('potentials', 'isi_lengkap')) {
                $table->longText('isi_lengkap')->nullable()->after('deskripsi');
            }

            if (! Schema::hasColumn('potentials', 'galeri')) {
                $table->json('galeri')->nullable()->after('foto');
            }
        });

        // Isi slug unik untuk data lama tanpa mengubah judul/deskripsi/foto
        $rows = DB::table('potentials')
            ->select(['id', 'judul', 'slug'])
            ->orderBy('id')
            ->get();

        $usedSlugs = [];
        foreach ($rows as $row) {
            if (! empty($row->slug)) {
                $usedSlugs[] = (string) $row->slug;
                continue;
            }

            $base = Str::slug((string) $row->judul);
            if ($base === '') {
                $base = 'potensi-' . $row->id;
            }

            $slug = $base;
            $counter = 2;
            while (
                in_array($slug, $usedSlugs, true) ||
                DB::table('potentials')->where('slug', $slug)->where('id', '!=', $row->id)->exists()
            ) {
                $slug = $base . '-' . $counter;
                $counter++;
            }

            DB::table('potentials')->where('id', $row->id)->update(['slug' => $slug]);
            $usedSlugs[] = $slug;
        }
    }

    public function down(): void
    {
        Schema::table('potentials', function (Blueprint $table) {
            if (Schema::hasColumn('potentials', 'slug')) {
                $table->dropUnique(['slug']);
                $table->dropColumn('slug');
            }

            $columns = array_values(array_filter([
                Schema::hasColumn('potentials', 'isi_lengkap') ? 'isi_lengkap' : null,
                Schema::hasColumn('potentials', 'galeri') ? 'galeri' : null,
            ]));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
