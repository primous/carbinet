<?php

use App\Enums\AppointmentStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rendez_vous', function (Blueprint $table) {
            $table->id();
            $table->string('nom_complet', 150);
            $table->string('telephone', 40);
            $table->string('email', 150)->nullable();
            $table->string('pilier_ou_service', 160)->index();
            $table->foreignId('diagnostic_id')->nullable()->constrained('diagnostics')->nullOnDelete();
            $table->date('date_souhaitee')->index();
            $table->string('creneau', 60);
            $table->text('message')->nullable();
            $table->string('statut', 40)->default(AppointmentStatus::EnAttente->value)->index();
            $table->text('notes_internes')->nullable();
            $table->timestamps();

            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rendez_vous');
    }
};
