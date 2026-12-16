
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Categories
        if (!Schema::hasTable('categories')) {
            Schema::create('categories', function (Blueprint $table) {
                $table->id();
                $table->string('name', 100);
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        // Locations
        if (!Schema::hasTable('locations')) {
            Schema::create('locations', function (Blueprint $table) {
                $table->id();
                $table->string('name', 100);
                $table->string('building', 100)->nullable();
                $table->string('floor', 20)->nullable();
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        // Inventories
        if (!Schema::hasTable('inventories')) {
            Schema::create('inventories', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->string('name');
                $table->foreignId('category_id')
                    ->constrained('categories');
                $table->foreignId('location_id')
                    ->constrained('locations');
                $table->text('description')->nullable();
                $table->integer('total_quantity')->default(1);
                $table->integer('available_quantity')->default(1);
                $table->enum('condition', [
                    'baik',
                    'rusak_ringan',
                    'rusak_berat'
                ])->default('baik');
                $table->string('photo')->nullable();
                $table->string('desc_state')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // Loans
        if (!Schema::hasTable('loans')) {
            Schema::create('loans', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')
                    ->constrained('users')
                    ->cascadeOnDelete();
                $table->foreignId('approver_id')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();
                $table->enum('status', [
                    'pending',
                    'approved',
                    'rejected',
                    'borrowed',
                    'returned',
                    'overdue'
                ])->default('pending');
                $table->date('loan_date');
                $table->date('return_date');
                $table->date('actual_return_date')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        // Loan Items
        if (!Schema::hasTable('loan_items')) {
            Schema::create('loan_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('loan_id')
                    ->constrained('loans')
                    ->cascadeOnDelete();
                $table->foreignId('inventory_id')
                    ->constrained('inventories');
                $table->integer('quantity')->default(1);
                $table->enum('condition_before', [
                    'baik',
                    'rusak_ringan',
                    'rusak_berat'
                ])->default('baik');
                $table->enum('condition_after', [
                    'baik',
                    'rusak_ringan',
                    'rusak_berat'
                ])->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_items');
        Schema::dropIfExists('loans');
        Schema::dropIfExists('inventories');
        Schema::dropIfExists('locations');
        Schema::dropIfExists('categories');
    }
};
