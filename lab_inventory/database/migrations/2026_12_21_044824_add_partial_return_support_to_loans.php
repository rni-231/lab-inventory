<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Add partial return status.
        DB::statement("
            ALTER TABLE loans
            MODIFY status ENUM(
                'pending',
                'approved',
                'rejected',
                'borrowed',
                'partially_returned',
                'returned',
                'overdue'
            ) NOT NULL DEFAULT 'pending'
        ");

        // Track cumulative returned quantity for each borrowed item.
        Schema::table('loan_items', function (Blueprint $table) {
            $table->unsignedInteger('returned_quantity')
                ->default(0)
                ->after('quantity');
        });

        // Record each return event.
        Schema::create('loan_returns', function (Blueprint $table) {
            $table->id();

            $table->foreignId('loan_id')
                ->constrained('loans')
                ->cascadeOnDelete();

            $table->foreignId('returned_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->dateTime('returned_at');
            $table->text('notes')->nullable();

            $table->timestamps();
        });

        // Record individual items and quantities in each return event.
        Schema::create('loan_return_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('loan_return_id')
                ->constrained('loan_returns')
                ->cascadeOnDelete();

            $table->foreignId('loan_item_id')
                ->constrained('loan_items')
                ->cascadeOnDelete();

            $table->unsignedInteger('quantity');

            $table->enum('condition', [
                'baik',
                'rusak_ringan',
                'rusak_berat'
            ]);

            $table->text('damage_notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_return_details');
        Schema::dropIfExists('loan_returns');

        Schema::table('loan_items', function (Blueprint $table) {
            $table->dropColumn('returned_quantity');
        });

        DB::statement("
            ALTER TABLE loans
            MODIFY status ENUM(
                'pending',
                'approved',
                'rejected',
                'borrowed',
                'returned',
                'overdue'
            ) NOT NULL DEFAULT 'pending'
        ");
    }
};
