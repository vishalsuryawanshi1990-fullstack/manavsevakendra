<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notices', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('body');
            $table->string('link')->nullable();
            $table->string('audience')->default('all_members'); // all_members, active_members, body_members, public_only
            $table->boolean('show_on_website')->default(true);
            $table->boolean('send_email')->default(true);
            $table->timestamp('sent_at')->nullable();
            $table->unsignedInteger('email_sent_count')->default(0);
            $table->unsignedInteger('email_failed_count')->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notices');
    }
};
