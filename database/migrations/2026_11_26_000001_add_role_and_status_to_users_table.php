<?php

use App\Enums\UserRole;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default(UserRole::Secretariat->value)->after('password')->index();
            $table->boolean('actif')->default(true)->after('role')->index();
            $table->timestamp('last_login_at')->nullable()->after('actif');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropIndex(['actif']);
            $table->dropColumn(['role', 'actif', 'last_login_at']);
        });
    }
};
