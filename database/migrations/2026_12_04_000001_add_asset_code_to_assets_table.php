<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->string('asset_code', 50)->nullable()->after('id');
        });

        DB::table('assets')->orderBy('id')->chunkById(200, function ($assets): void {
            foreach ($assets as $asset) {
                DB::table('assets')
                    ->where('id', $asset->id)
                    ->update([
                        'asset_code' => 'AST-IT-' . str_pad((string) $asset->id, 4, '0', STR_PAD_LEFT),
                    ]);
            }
        });

        Schema::table('assets', function (Blueprint $table) {
            $table->unique('asset_code');
        });
    }

    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropUnique(['asset_code']);
            $table->dropColumn('asset_code');
        });
    }
};
