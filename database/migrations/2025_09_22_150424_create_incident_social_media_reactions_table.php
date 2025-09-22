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
        Schema::create('incident_social_media_reactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('incident_id')->constrained('incidents')->onDelete('cascade');

            $table->string('platform'); // twitter, facebook, instagram, etc.
            $table->string('post_id')->nullable(); // platform-specific unique ID
            $table->string('author_name')->nullable();
            $table->string('author_handle')->nullable(); // e.g. @username
            $table->string('author_profile_url')->nullable();

            $table->text('content')->nullable(); // full text content of the post
            $table->jsonb('media')->nullable();
            // store images/videos as array of URLs or paths to your storage
            // e.g. ["https://cdn/.../photo1.jpg", "https://cdn/.../video.mp4"]

            $table->unsignedInteger('like_count')->default(0);
            $table->unsignedInteger('share_count')->default(0);
            $table->unsignedInteger('comment_count')->default(0);

            $table->string('post_url');
            $table->string('post_archive_url');

            $table->foreignId('added_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incident_reactions');
    }
};
