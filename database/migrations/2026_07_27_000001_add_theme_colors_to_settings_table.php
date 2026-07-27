<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->string('primary_color')->default('#10b981')->after('logo_path');
            $table->string('secondary_color')->default('#0f172a')->after('primary_color');
            $table->string('accent_color')->default('#0d9488')->after('secondary_color');
            $table->string('theme_preset')->default('emerald')->after('accent_color');
            $table->string('tagline')->default('Medical System')->after('hospital_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['primary_color', 'secondary_color', 'accent_color', 'theme_preset', 'tagline']);
        });
    }
};
