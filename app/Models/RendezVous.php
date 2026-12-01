<?php

namespace App\Models;

use App\Enums\AppointmentStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RendezVous extends Model
{
    use HasFactory;

    protected $table = 'rendez_vous';

    protected $fillable = [
        'nom_complet',
        'telephone',
        'email',
        'pilier_ou_service',
        'diagnostic_id',
        'date_souhaitee',
        'creneau',
        'message',
        'statut',
        'notes_internes',
    ];

    protected function casts(): array
    {
        return [
            'date_souhaitee' => 'date',
            'statut' => AppointmentStatus::class,
        ];
    }

    public function diagnostic(): BelongsTo
    {
        return $this->belongsTo(Diagnostic::class);
    }

    public function scopeEnAttente(Builder $query): Builder
    {
        return $query->where('statut', AppointmentStatus::EnAttente->value);
    }
}
