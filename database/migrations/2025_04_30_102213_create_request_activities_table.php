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
        Schema::create('request_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('request_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('short_description')->default(null);
            $table->text('description')->default(null);
            $table->text('attachments')->default(null);
            $table->json('user_details');
            $table->enum('publicly', ['yes', 'no'])->default('no');
            $table->enum('status', ['inprogress', 'hold', 'pending', 'cancle', 'completed'])->default('inprogress');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('request_activities');
    }
};
