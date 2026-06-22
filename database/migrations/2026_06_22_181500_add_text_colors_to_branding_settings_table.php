<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('branding_settings', function (Blueprint $table) {
            $table->string('text_color', 7)->default('#232c3a')->after('secondary_color');
            $table->string('muted_text_color', 7)->default('#64748b')->after('text_color');
        });
    }

    public function down(): void
    {
        Schema::table('branding_settings', function (Blueprint $table) {
            $table->dropColumn(['text_color', 'muted_text_color']);
        });
    }
};
