<?php

use App\Enums\DiagnosticFollowUpStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diagnostics', function (Blueprint $table) {
            $table->id();
            $table->string('profil', 80)->index();
            $table->json('reponses_json');
            $table->unsignedTinyInteger('score')->index();
            $table->string('niveau_risque', 30)->index();
            $table->json('recommandations_json');
            $table->string('nom_prospect', 150);
            $table->string('telephone', 40);
            $table->string('email', 150)->nullable();
            $table->string('statut_suivi', 40)->default(DiagnosticFollowUpStatus::Nouveau->value)->index();
            $table->timestamps();

            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diagnostics');
    }
};
