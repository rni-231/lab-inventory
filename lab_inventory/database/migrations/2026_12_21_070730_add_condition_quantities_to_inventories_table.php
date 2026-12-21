
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inventories', function (Blueprint $table) {
            $table->unsignedInteger('good_quantity')->default(0)->after('condition');
            $table->unsignedInteger('light_damage_quantity')->default(0)->after('good_quantity');
            $table->unsignedInteger('heavy_damage_quantity')->default(0)->after('light_damage_quantity');
            $table->unsignedInteger('repair_quantity')->default(0)->after('heavy_damage_quantity');
        });

        // Data barang lama dianggap dalam kondisi baik.
        DB::table('inventories')->update([
            'good_quantity' => DB::raw('total_quantity'),
            'light_damage_quantity' => 0,
            'heavy_damage_quantity' => 0,
            'repair_quantity' => 0,
        ]);
    }

    public function down(): void
    {
        Schema::table('inventories', function (Blueprint $table) {
            $table->dropColumn([
                'good_quantity',
                'light_damage_quantity',
                'heavy_damage_quantity',
                'repair_quantity',
            ]);
        });
    }
};
