<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('certifications', function (Blueprint $table) {
            // Add the image_path column to store the image path
            $table->string('image')->nullable();  // Change the column type if necessary (e.g., text for larger data)
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('certifications', function (Blueprint $table) {
            //
        });
    }
};
