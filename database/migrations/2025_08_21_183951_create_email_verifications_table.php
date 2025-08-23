<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('email_verifications', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id')->nullable();

            // Pending user (for email verification during registration)
            $table->unsignedBigInteger('pending_user_id')->nullable();

            $table->string('purpose'); // register / reset_password / etc
            $table->string('code');
            $table->timestamp('expires_at');
            $table->timestamps();

            // Optional foreign keys
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('pending_user_id')->references('id')->on('pending_users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_verifications');
    }
};

