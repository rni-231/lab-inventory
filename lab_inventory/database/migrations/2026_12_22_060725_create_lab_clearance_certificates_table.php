
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lab_clearance_certificates', function (Blueprint $table) {
            $table->id();

            $table->string('certificate_number', 100)->unique();

            // Snapshot identitas mahasiswa saat surat diterbitkan.
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('student_name');
            $table->string('student_nim', 50);

            // Admin yang menerbitkan surat.
            $table->foreignId('issued_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->date('issued_at');

            $table->string('pdf_path')->nullable();

            $table->timestamps();

            $table->index(['student_nim', 'issued_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_clearance_certificates');
    }
};
