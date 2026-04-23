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
    Schema::create('snacks', function (Blueprint $table) {
        $table->id();
        $table->string('name');           // Idagdag ito para sa snack name
        $table->decimal('price', 8, 2);   // Idagdag ito para sa price
        $table->string('image')->nullable(); // Idagdag ito para sa image path
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('snacks');
    }
};
