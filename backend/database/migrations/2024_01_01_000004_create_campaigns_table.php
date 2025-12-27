<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('banner_image')->nullable();
            $table->timestamp('start_date');
            $table->timestamp('end_date');
            $table->boolean('is_special')->default(false);
            $table->enum('status', ['DRAFT', 'SCHEDULED', 'ACTIVE', 'ENDED', 'CANCELLED'])->default('DRAFT');
            $table->integer('discount_percentage')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('slug');
            $table->index(['status', 'start_date', 'end_date']);
            $table->index('is_special');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
