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
        Schema::table('products', function (Blueprint $table) {
            $table->json('screenshots')->nullable()->after('image');
            $table->string('video_url')->nullable()->after('demo_url');
            $table->string('browser_support')->nullable()->after('file_path');
            $table->string('framework')->nullable()->after('browser_support');
            $table->text('documentation')->nullable()->after('framework');
            $table->enum('license_type', ['single', 'multiple', 'extended'])->nullable()->after('documentation');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['screenshots', 'video_url', 'browser_support', 'framework', 'documentation', 'license_type']);
        });
    }
};
