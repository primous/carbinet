<?php

namespace App\Models;

use App\Enums\ArticleStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Article extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'titre',
        'slug',
        'categorie',
        'extrait',
        'contenu',
        'meta_title',
        'meta_description',
        'image_couverture',
        'statut',
        'published_at',
        'auteur_id',
    ];

    protected function casts(): array
    {
        return [
            'statut' => ArticleStatus::class,
            'published_at' => 'datetime',
        ];
    }

    /** URL publique du visuel de couverture (téléversé dans l'admin), ou null. */
    public function coverUrl(): ?string
    {
        $path = $this->image_couverture;

        return filled($path) && Storage::disk('public')->exists($path)
            ? Storage::disk('public')->url($path)
            : null;
    }

    public function auteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'auteur_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('statut', ArticleStatus::Publie->value)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }
}
