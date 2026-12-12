
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('clues')) {
            Schema::create('clues', function (Blueprint $table) {
                $table->integer('clue_id')->autoIncrement()->primary();
                $table->integer('case_id');
                $table->integer('location_id')->nullable();
                $table->string('name', 100);
                $table->text('description');
                $table->string('clue_type', 20);
                $table->integer('points_to_suspect_id')->nullable();
                $table->boolean('is_red_herring')->default(false);
                $table->integer('requires_item_id')->nullable();
                
                $table->index('case_id', 'fk_clues_case');
                $table->index('points_to_suspect_id', 'fk_clues_suspect');
                $table->index('requires_item_id', 'fk_clues_item');
            });
        }
    }

    public function down(): void
    {
        // Tabel lama tidak dihapus.
    }
};
