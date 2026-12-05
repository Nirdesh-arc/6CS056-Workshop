<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            // Every course belongs to one user (the staff member who created it)
            $table->foreignId('user_id')
                ->after('id')
                ->constrained()
                ->cascadeOnDelete();
        });
    }

    public function down(): void
{
    if (Schema::hasColumn('courses', 'user_id')) {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });
    }
}
};
