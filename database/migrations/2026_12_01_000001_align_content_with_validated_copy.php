<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Aligne les données sur le copywriting validé :
 * - 3 piliers (titres, promesses) et répartition des 10 services ;
 * - paramètres du cabinet (titre du hero, horaires, lien Google Maps).
 * Sans effet sur une base vide (le seeder crée directement la bonne structure).
 */
return new class extends Migration
{
    private const PILLARS = [
        '01' => [
            'titre' => 'Stratégie & Optimisation Fiscale',
            'promesse' => 'Réduire légalement votre charge fiscale et sécuriser durablement vos rapports avec le fisc.',
            'services' => ['conseil-fiscal', 'declarations-de-revenus', 'imposition-des-petites-entreprises', 'droit-fiscal'],
        ],
        '02' => [
            'titre' => 'Comptabilité & Pilotage Financier',
            'promesse' => "Disposer d'une comptabilité irréprochable et d'indicateurs fiables pour décider sans risque.",
            'services' => ['comptabilite', 'tenue-de-livres', 'conseil-financier'],
        ],
        '03' => [
            'titre' => 'Conseil Stratégique & Sécurité Juridique',
            'promesse' => 'Protéger vos intérêts et structurer votre développement sur des bases juridiques solides.',
            'services' => ['conseil-en-affaires', 'consultation-juridique', 'droit-des-affaires'],
        ],
    ];

    public function up(): void
    {
        foreach (self::PILLARS as $code => $pillar) {
            $pilierId = DB::table('piliers')->where('code', $code)->value('id');

            if (! $pilierId) {
                continue;
            }

            DB::table('piliers')->where('id', $pilierId)->update([
                'titre' => $pillar['titre'],
                'promesse' => $pillar['promesse'],
                'updated_at' => now(),
            ]);

            foreach ($pillar['services'] as $index => $slug) {
                DB::table('services')->where('slug', $slug)->update([
                    'pilier_id' => $pilierId,
                    'ordre' => $index + 1,
                    'updated_at' => now(),
                ]);
            }
        }

        $settings = [
            'hero_titre' => "Payez exactement ce que vous devez à l'État.",
            'horaires' => 'Lundi – Vendredi : 08h00 – 18h00 · Samedi : 08h00 – 14h00',
            'google_maps_url' => 'https://www.google.com/maps/place/IFS+Cabinet+Conseil/@6.3709215,2.3490073,17z/data=!4m15!1m8!3m7!1s0x1023574e1bb8f0f3:0xf92156c0c9e4f16a!2sIFS+Cabinet+Conseil!8m2!3d6.3709336!4d2.3515409!10e1!16s%2Fg%2F11z8grf_m7!3m5!1s0x1023574e1bb8f0f3:0xf92156c0c9e4f16a!8m2!3d6.3709336!4d2.3515409!16s%2Fg%2F11z8grf_m7',
        ];

        foreach ($settings as $key => $value) {
            DB::table('parametres_cabinet')->where('cle', $key)->update(['valeur' => $value, 'updated_at' => now()]);
        }

        Cache::forget('cabinet.piliers.with_services');
        Cache::forget('cabinet.parametres.map');
    }

    public function down(): void
    {
        // Migration de contenu : pas de retour arrière automatique.
    }
};
