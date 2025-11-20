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
    Schema::create('posts', function (Blueprint $table) {
        $table->id();
        $table->string('post_thumbnail')->nullable();
        $table->string('post_title');
        $table->foreignId('post_author')->constrained('users')->onDelete('cascade');
        $table->timestamp('post_date')->useCurrent();
        $table->longText('post_content');
        $table->enum('post_status', ['draft', 'published'])->default('draft');
        $table->string('post_type')->default('post');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
