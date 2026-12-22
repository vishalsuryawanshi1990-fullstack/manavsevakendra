<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('member_number')->unique();
            $table->foreignId('membership_application_id')->nullable()->unique()->constrained()->nullOnDelete();
            $table->string('full_name');
            $table->string('mobile', 20)->nullable();
            $table->string('whatsapp', 20)->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('taluka')->nullable();
            $table->string('district')->nullable();
            $table->string('blood_group', 5)->nullable();
            $table->string('occupation')->nullable();
            $table->string('membership_type')->default('life'); // life, annual, honorary, volunteer
            $table->date('joined_on')->nullable();
            $table->date('valid_until')->nullable();
            $table->string('status')->default('active'); // active, inactive
            $table->boolean('notify_email')->default(true);
            $table->boolean('notify_whatsapp')->default(true);
            $table->string('photo_path')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
