<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('news')) {
            return;
        }

        Schema::create('news', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id')->nullable();
            $table->string('name', 100)->nullable();
            $table->string('email')->nullable();
            $table->string('title');
            $table->text('content');
            $table->string('image_path')->nullable();
            $table->unsignedInteger('status_id');
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('status_id')->references('id')->on('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};
