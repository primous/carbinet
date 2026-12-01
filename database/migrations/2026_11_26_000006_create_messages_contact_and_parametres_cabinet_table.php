<?php

use App\Enums\ContactMessageStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messages_contact', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 150);
            $table->string('telephone', 40);
            $table->string('email', 150);
            $table->string('objet', 200);
            $table->text('message');
            $table->string('statut', 30)->default(ContactMessageStatus::NonLu->value)->index();
            $table->timestamps();

            $table->index('created_at');
        });

        Schema::create('parametres_cabinet', function (Blueprint $table) {
            $table->id();
            $table->string('cle', 100)->unique();
            $table->text('valeur')->nullable();
            $table->string('groupe', 50)->default('general')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parametres_cabinet');
        Schema::dropIfExists('messages_contact');
    }
};
