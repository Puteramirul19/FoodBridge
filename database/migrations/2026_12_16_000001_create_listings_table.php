<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partner_id')->constrained()->cascadeOnDelete();
            $table->string('title', 100);
            $table->text('description')->nullable();
            $table->string('category', 20);
            $table->json('diets');
            $table->json('allergens');
            $table->unsignedInteger('portions');
            $table->unsignedInteger('portions_left');
            $table->unsignedInteger('max_per_person');
            $table->dateTime('pickup_from');
            $table->dateTime('pickup_until')->index();
            $table->text('instructions')->nullable();
            $table->string('photo_path')->nullable();
            $table->timestamp('withdrawn_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};
