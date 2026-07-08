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
    Schema::create('books', function (Blueprint $table) {
        $table->id();

        $table->foreignId('category_id')->constrained()->onDelete('cascade');
        $table->foreignId('author_id')->constrained()->onDelete('cascade');

        $table->string('title');
        $table->string('isbn')->unique();
        $table->string('publisher');
        $table->string('edition');
        $table->string('language');
        $table->decimal('price', 8, 2);

        $table->integer('quantity');
        $table->integer('available_quantity');

        $table->string('rack_no');
        $table->string('cover_image')->nullable();

        $table->boolean('status')->default(1);

        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
