<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('borrowings', 'borrow_number')) {
            Schema::table('borrowings', function (Blueprint $table) {
                $table->string('borrow_number')->nullable();
            });
        }

        if (!Schema::hasColumn('borrowings', 'return_number')) {
            Schema::table('borrowings', function (Blueprint $table) {
                $table->string('return_number')->nullable();
            });
        }

        DB::table('borrowings')->orderBy('id')->each(function ($borrowing) {
            if (empty($borrowing->borrow_number)) {
                DB::table('borrowings')
                    ->where('id', $borrowing->id)
                    ->update([
                        'borrow_number' => 'BRW-' . str_pad((string) $borrowing->id, 6, '0', STR_PAD_LEFT),
                    ]);
            }

            if ($borrowing->status === 'returned' && !empty($borrowing->return_date) && empty($borrowing->return_number)) {
                DB::table('borrowings')
                    ->where('id', $borrowing->id)
                    ->update([
                        'return_number' => 'RTN-' . str_pad((string) $borrowing->id, 6, '0', STR_PAD_LEFT),
                    ]);
            }
        });

        Schema::table('borrowings', function (Blueprint $table) {
            $table->unique('borrow_number');
            $table->unique('return_number');
        });
    }

    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            $table->dropUnique(['borrow_number']);
            $table->dropUnique(['return_number']);
            $table->dropColumn(['borrow_number', 'return_number']);
        });
    }
};
