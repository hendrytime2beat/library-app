<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('books', 'sku')) {
            return;
        }

        Schema::table('books', function (Blueprint $table) {
            $table->string('sku')->nullable();
        });

        DB::table('books')->orderBy('id')->each(function ($book) {
            DB::table('books')
                ->where('id', $book->id)
                ->update(['sku' => 'BK-' . str_pad((string) $book->id, 4, '0', STR_PAD_LEFT)]);
        });

        DB::statement('ALTER TABLE books ALTER COLUMN sku SET NOT NULL');

        Schema::table('books', function (Blueprint $table) {
            $table->unique('sku');
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropUnique(['sku']);
            $table->dropColumn('sku');
        });
    }
};
