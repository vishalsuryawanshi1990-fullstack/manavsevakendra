<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category')->nullable();
            $table->text('summary')->nullable();
            $table->longText('description')->nullable();
            $table->string('location')->nullable();
            $table->date('activity_date')->nullable();
            $table->unsignedInteger('beneficiaries')->default(0);
            $table->unsignedInteger('volunteers')->default(0);
            $table->decimal('expense', 12, 2)->default(0);
            $table->string('cover_path')->nullable();
            $table->string('status')->default('completed'); // planned, ongoing, completed
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
