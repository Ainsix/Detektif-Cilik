
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('players')) {
            Schema::create('players', function (Blueprint $table) {
                $table->increments('player_id');
                $table->string('username', 50)->unique();
                $table->string('display_name', 100);
                $table->string('avatar', 100)->nullable();
                $table->string('detective_rank', 50)->default('Detektif Pemula');
                $table->integer('xp')->default(0);
                $table->timestamp('created_at')->useCurrent();
            });
        }
    }

    public function down(): void
    {
        // Tidak menghapus tabel players yang sudah ada.
    }
};
