
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'google_id')) {
                $table->string('google_id')->nullable();
            }

            if (!Schema::hasColumn('users', 'google_avatar')) {
                $table->string('google_avatar')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = [];

            if (Schema::hasColumn('users', 'google_id')) {
                $columns[] = 'google_id';
            }

            if (Schema::hasColumn('users', 'google_avatar')) {
                $columns[] = 'google_avatar';
            }

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
