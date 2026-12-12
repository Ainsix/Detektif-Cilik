
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('dialogues')) {
            Schema::create('dialogues', function (Blueprint $table) {
                $table->integer('dialogue_id')->autoIncrement()->primary();
                $table->integer('suspect_id');
                $table->text('question');
                $table->text('answer');
                $table->integer('unlocks_clue_id')->nullable();

                $table->index('suspect_id', 'fk_dialogues_suspect');
                $table->index('unlocks_clue_id', 'fk_dialogues_clue');
            });
        }
    }

    public function down(): void
    {
        // Tidak menghapus tabel dialogues yang sudah ada.
    }
};
