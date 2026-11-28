<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('favorites', function (Blueprint $table) {
            if (!Schema::hasColumn('favorites', 'accomodation_id')) {
                $table->foreignId('accomodation_id')->constrained('accomodations')->onDelete('cascade')->after('place_id')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('favorites', function (Blueprint $table) {
            if (Schema::hasColumn('favorites', 'accomodation_id')) {
                $table->dropForeign('favorites_accomodation_id_foreign');
                $table->dropColumn('accomodation_id');
            }
        });
    }
};
