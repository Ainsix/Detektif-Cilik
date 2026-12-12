
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('cases')) {
            Schema::create('cases', function (Blueprint $table) {
                $table->increments('case_id');
                $table->string('title', 150);
                $table->text('story_intro');
                $table->integer('difficulty');
                $table->unsignedBigInteger('location_id')->nullable();
                $table->unsignedBigInteger('culprit_id')->nullable();
                $table->text('solution_text')->nullable();
                $table->integer('xp_reward')->default(50);
                $table->string('required_rank', 50)
                    ->nullable()
                    ->default('Detektif Pemula');
            });
        }
    }

    public function down(): void
    {
        // Tidak menghapus tabel cases yang sudah ada.
    }
};
