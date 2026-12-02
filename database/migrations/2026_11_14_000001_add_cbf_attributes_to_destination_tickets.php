<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('destination_tickets', function (Blueprint $table) {
            $table->string('category', 100)->nullable()->after('location')->index();
            $table->text('features')->nullable()->after('category');
        });

        DB::table('destination_tickets')->where('name', 'Pantai Carita')->whereNull('category')->update([
            'category' => 'Pantai',
            'features' => 'berenang snorkeling keluarga pasir pantai matahari terbenam',
        ]);
        DB::table('destination_tickets')->where('name', 'Curug Putri')->whereNull('category')->update([
            'category' => 'Alam',
            'features' => 'air terjun trekking fotografi petualangan alam',
        ]);
    }

    public function down(): void
    {
        Schema::table('destination_tickets', function (Blueprint $table) {
            $table->dropIndex(['category']);
            $table->dropColumn(['category', 'features']);
        });
    }
};
