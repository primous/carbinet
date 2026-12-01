<?php

namespace App\Models;

use App\Enums\DiagnosticFollowUpStatus;
use App\Enums\DiagnosticRiskLevel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Diagnostic extends Model
{
    use HasFactory;

    protected $fillable = [
        'profil',
        'reponses_json',
        'score',
        'niveau_risque',
        'recommandations_json',
        'nom_prospect',
        'telephone',
        'email',
        'statut_suivi',
    ];

    protected function casts(): array
    {
        return [
            'reponses_json' => 'array',
            'recommandations_json' => 'array',
            'score' => 'integer',
            'niveau_risque' => DiagnosticRiskLevel::class,
            'statut_suivi' => DiagnosticFollowUpStatus::class,
        ];
    }

    public function rendezVous(): HasMany
    {
        return $this->hasMany(RendezVous::class);
    }

    public function scopeCritique(Builder $query): Builder
    {
        return $query->where('niveau_risque', DiagnosticRiskLevel::Critique->value);
    }

    public function scopeNouveau(Builder $query): Builder
    {
        return $query->where('statut_suivi', DiagnosticFollowUpStatus::Nouveau->value);
    }
}
