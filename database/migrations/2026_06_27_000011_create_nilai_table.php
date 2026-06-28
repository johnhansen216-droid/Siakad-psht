<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->onDelete('cascade');
            $table->foreignId('jadwal_id')->constrained('jadwal')->onDelete('cascade');
            $table->decimal('tugas', 5, 2)->default(0.00);
            $table->decimal('uts', 5, 2)->default(0.00);
            $table->decimal('uas', 5, 2)->default(0.00);
            $table->decimal('nilai_akhir', 5, 2)->default(0.00);
            $table->enum('nilai_huruf', ['A', 'AB', 'B', 'BC', 'C', 'CD', 'D', 'E'])->default('E');
            $table->timestamp('created_at')->nullable()->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrent()->useCurrentOnUpdate();

            $table->unique(['mahasiswa_id', 'jadwal_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai');
    }
};
