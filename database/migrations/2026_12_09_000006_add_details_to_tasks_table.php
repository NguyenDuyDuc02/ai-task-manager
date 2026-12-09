<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->text('instructions')->nullable()->after('description');
            $table->text('example')->nullable()->after('instructions');
            $table->string('image_url')->nullable()->after('example');
            $table->string('video_url')->nullable()->after('image_url');
            $table->json('resources')->nullable()->after('video_url');
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn(['instructions', 'example', 'image_url', 'video_url', 'resources']);
        });
    }
};
