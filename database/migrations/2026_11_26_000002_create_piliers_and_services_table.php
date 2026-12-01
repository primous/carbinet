<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('piliers', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique();
            $table->string('titre');
            $table->text('promesse');
            $table->unsignedSmallInteger('ordre')->default(1)->index();
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pilier_id')->constrained('piliers')->cascadeOnDelete();
            $table->string('slug')->unique();
            $table->string('titre');
            $table->text('resume');
            $table->longText('description')->nullable();
            $table->unsignedSmallInteger('ordre')->default(1)->index();
            $table->boolean('actif')->default(true)->index();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
        Schema::dropIfExists('piliers');
    }
};
