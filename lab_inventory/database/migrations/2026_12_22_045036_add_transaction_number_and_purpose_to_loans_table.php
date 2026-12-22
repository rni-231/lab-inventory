
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->string('transaction_number', 30)
                ->nullable()
                ->unique();

            $table->text('purpose')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropUnique(['transaction_number']);
            $table->dropColumn([
                'transaction_number',
                'purpose',
            ]);
        });
    }
};
