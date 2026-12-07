<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laptop_assignments', function (Blueprint $table) {
            $table->string('excel_sl_no')->nullable();
            $table->string('delivery_challan_no')->nullable();
            $table->text('consign_address')->nullable();
            $table->string('delivery_location')->nullable();
            $table->date('installation_date')->nullable();
            $table->date('acceptance_date')->nullable();
            $table->string('seal')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('laptop_assignments', function (Blueprint $table) {
            $table->dropColumn([
                'excel_sl_no',
                'delivery_challan_no',
                'consign_address',
                'delivery_location',
                'installation_date',
                'acceptance_date',
                'seal',
            ]);
        });
    }
};
