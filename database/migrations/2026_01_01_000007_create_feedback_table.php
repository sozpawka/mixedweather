<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('feedback')) {
            return;
        }

        Schema::create('feedback', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id')->nullable();
            $table->string('name', 100)->nullable();
            $table->string('email')->nullable();
            $table->string('subject');
            $table->text('message');
            $table->unsignedInteger('status_id');
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('status_id')->references('id')->on('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feedback');
    }
};
