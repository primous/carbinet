<?php

namespace App\Support;

use App\Models\ParametreCabinet;
use Illuminate\Support\Facades\Storage;

/**
 * Contenu de la page d'accueil, modifiable dans l'admin (page « Contenu du site »).
 * Stocké dans parametres_cabinet sous les clés « accueil.<section> » (JSON) ;
 * à défaut, les valeurs de config/home.php sont utilisées.
 */
class HomeContent
{
    public const PREFIX = 'accueil.';

    /** Sections éditables stockées en JSON. */
    public const SECTIONS = ['stats', 'process', 'testimonials', 'proof', 'legal', 'faq'];

    public static function get(string $section): mixed
    {
        $raw = ParametreCabinet::getValue(self::PREFIX.$section);

        if (filled($raw)) {
            $decoded = json_decode((string) $raw, true);

            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return config('home.'.$section);
    }

    /**
     * Témoignages, chiffres de preuve et références légales : visibles seulement si publiés.
     */
    public static function showProof(): bool
    {
        $raw = ParametreCabinet::getValue(self::PREFIX.'publish_proof');

        if ($raw !== null && $raw !== '') {
            return $raw === '1';
        }

        return (bool) config('home.show_placeholder_content');
    }

    /** Photo de la bannière : téléversée dans l'admin, sinon config, sinon null (illustration). */
    public static function heroImageUrl(): ?string
    {
        if (filled($path = ParametreCabinet::getValue(self::PREFIX.'hero_image')) && Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->url($path);
        }

        $fallback = config('home.hero_image');

        return $fallback && file_exists(public_path($fallback)) ? asset($fallback) : null;
    }

    /** Portrait du fondateur : téléversé dans l'admin, sinon image fournie. */
    public static function founderPortraitUrl(): string
    {
        if (filled($path = ParametreCabinet::getValue(self::PREFIX.'founder_portrait')) && Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->url($path);
        }

        return asset('images/portrait-orpheric-tokpo.jpg');
    }
}
