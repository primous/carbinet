<?php

namespace App\Support;

use App\Models\ParametreCabinet;

/**
 * Coordonnées et liens du cabinet, modifiables dans l'admin (Paramètres du cabinet).
 * Chaque valeur retombe sur un défaut si le paramètre est absent ou vide.
 * Partagé avec toutes les vues sous le nom $cabinet (voir AppServiceProvider).
 */
class CabinetSettings
{
    /** @var array<string, string>|null */
    private static ?array $resolved = null;

    /**
     * @return array<string, string>
     */
    public static function all(): array
    {
        if (self::$resolved !== null) {
            return self::$resolved;
        }

        $get = fn (string $key, string $default): string => filled($value = ParametreCabinet::getValue($key)) ? trim((string) $value) : $default;

        $phone = $get('telephone', config('cabinet.phone_display', '+229 01 96 24 20 24'));
        $whatsapp = preg_replace('/\D+/', '', $get('whatsapp', config('cabinet.whatsapp_number', '2290196242024')));
        $hours = $get('horaires', 'Lundi – Vendredi : 08h00 – 18h00 · Samedi : 08h00 – 14h00');

        return self::$resolved = [
            'phone' => $phone,
            'phone_href' => 'tel:'.preg_replace('/[^\d+]/', '', $phone),
            'whatsapp' => $whatsapp,
            'whatsapp_url' => 'https://wa.me/'.$whatsapp,
            'email' => $get('email_contact', 'contact@ifscabinetconseil.com'),
            'hours' => $hours,
            'maps_url' => $get('google_maps_url', (string) config('cabinet.maps_url')),
            'linkedin_url' => $get('linkedin_url', 'https://www.linkedin.com/in/orpheric-joris-tokpo-b1ab42211/'),
            'facebook_url' => $get('facebook_url', 'https://www.facebook.com/profile.php?id=61590394178927'),
            'instagram_url' => $get('instagram_url', 'https://www.instagram.com/ifscabinetconseil/'),
            'hero_title' => $get('hero_titre', "Payez exactement ce que vous devez à l'État."),
        ];
    }

    public static function get(string $key, string $default = ''): string
    {
        return self::all()[$key] ?? $default;
    }

    /**
     * Horaires découpés en lignes (séparateur « · », « | » ou retour à la ligne).
     *
     * @return list<string>
     */
    public static function hoursLines(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\s*[·|\n]\s*/u', self::get('hours')) ?: [])));
    }

    /** À appeler après modification des paramètres (tests, observateur). */
    public static function flush(): void
    {
        self::$resolved = null;
    }
}
