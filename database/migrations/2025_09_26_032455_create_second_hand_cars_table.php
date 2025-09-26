<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void {
    Schema::create('second_hand_cars', function (Blueprint $table) {
        $table->id();
        $table->string('brand')->index();
        $table->string('model');
        $table->year('year');
        $table->integer('mileage')->unsigned();
        $table->decimal('engine_volume', 4, 1)->unsigned()->nullable();
        $table->string('fuel_type', 50);
        $table->string('transmission', 50);
        $table->bigInteger('price')->unsigned();
        $table->string('color', 50);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('second_hand_cars');
    }
};
