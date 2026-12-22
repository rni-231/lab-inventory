
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;


return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->change();

            $table->string('borrower_type', 30)->nullable()->after('user_id');
            $table->string('borrower_name', 150)->nullable()->after('borrower_type');
            $table->string('borrower_identity', 100)->nullable()->after('borrower_name');
            $table->string('borrower_contact', 50)->nullable()->after('borrower_identity');
        });
    }

    public function down(): void
    {
        if (DB::table('loans')->whereNull('user_id')->exists()) {
            throw new \RuntimeException(
                'Migration dibatalkan karena masih ada data peminjaman tanpa akun pengguna.'
            );
        }

        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn([
                'borrower_type',
                'borrower_name',
                'borrower_identity',
                'borrower_contact',
            ]);

            $table->foreignId('user_id')->nullable(false)->change();
        });
    }
};
