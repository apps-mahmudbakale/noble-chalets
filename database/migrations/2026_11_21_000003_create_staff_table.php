<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role');
            $table->string('department');
            $table->string('email')->nullable()->unique();
            $table->string('phone')->nullable();
            $table->string('shift')->nullable();
            $table->string('location')->nullable();
            $table->unsignedTinyInteger('rating')->default(5);
            $table->string('status')->default('active');
            $table->timestamps();

            $table->index('department');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};
