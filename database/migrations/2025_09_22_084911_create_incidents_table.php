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
        Schema::create('incidents', function (Blueprint $table) {
            $table->id();
            $table->string('ref_no')->unique();
            $table->dateTime('reported_on');
            $table->date('happened_at');
            $table->string('featured_image')->nullable();
            $table->string('reporter');
            $table->string('incident_type'); // Bribery, Vandalism, Harassment, Theft, Other
            $table->string('location');
            $table->text('nature_of_incident');
            $table->longText('description');
            $table->unsignedInteger('num_of_people_died')->default(0);
            $table->unsignedInteger('num_of_people_injured')->default(0);
            $table->boolean('is_anonymous')->default(false);
            $table->foreignId('added_by_id')->constrained('users', 'id');
            $table->string('status')->default('active'); // ['active', 'under_review', 'police_investigation', 'resolved', 'informed']
            $table->timestamps();

            // index
            $table->index('location');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incidents');
    }
};
