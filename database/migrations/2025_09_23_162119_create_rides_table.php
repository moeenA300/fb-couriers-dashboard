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
    Schema::create('rides', function (Blueprint $table) {
        $table->id();
        $table->foreignId('driver_id')->constrained('drivers')->onDelete('cascade');
        
        $table->date('date');   // auto system date
        $table->string('day');  // auto system day
        
        $table->integer('normal_orders');
        $table->decimal('normal_rate', 8, 2);
        $table->decimal('normal_total', 10, 2);
        
        $table->integer('special_orders');
        $table->decimal('special_rate', 8, 2);
        $table->decimal('special_total', 10, 2);
        
        $table->decimal('gross_total', 12, 2);
        $table->string('image_path')->nullable();
        
        $table->timestamps();
    });
}




    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rides');
    }
};
