<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('cities')) {
            return;
        }

        Schema::create('cities', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('external_id')->nullable();
            $table->string('name', 120);
            $table->decimal('lat', 8, 6);
            $table->decimal('lon', 9, 6);

            $table->unique(['lat', 'lon']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cities');
    }
};
