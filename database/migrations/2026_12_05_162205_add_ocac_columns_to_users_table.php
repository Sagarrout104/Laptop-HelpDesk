<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('laptop_id')
                ->nullable()
                ->constrained('laptops')
                ->nullOnDelete();

            $table->string('designation')->nullable();

            $table->string('recipient_key', 64)
                ->nullable()
                ->unique();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('laptop_id');
            $table->dropUnique(['recipient_key']);

            $table->dropColumn('designation');
        });
    }
};
