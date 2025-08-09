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
  Schema::create('videos', function (Blueprint $table) {
    $table->id();

    // Define columns first:
    $table->unsignedBigInteger('user_id'); // the databse should know that the column exists before it links it to the users table
    $table->unsignedBigInteger('category_id');
    $table->unsignedBigInteger('distribution_type_id');

    $table->string('title');
    $table->text('description')->nullable();
    $table->integer('duration')->nullable();

    // Now add foreign key constraints:
    $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
    $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
    $table->foreign('distribution_type_id')->references('id')->on('distribution_types')->onDelete('cascade');

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('videos');
    }
};
