<?php

namespace App\Support;

/**
 * Diagnostic Express de Sécurité Fiscale — source unique des questions, réponses et barème.
 * Libellés : copywriting validé (Section 3), repris mot pour mot.
 *
 * Barème : score = 20 (socle) + points « comptabilité & déclarations » (max 45)
 *          + points « stratégie d'optimisation » (max 35) → 26 à 100.
 * Niveaux (écran de résultats) : 0–49 Exposition Élevée · 50–79 Conformité Perfectible · 80–100 Gestion Maîtrisée.
 */
class DiagnosticQuestions
{
    public const BASE_SCORE = 20;

    public const STEPS = [
        1 => [
            'field' => 'profil',
            'label' => 'Statut & Structure',
            'question' => "Quelle est votre situation actuelle face à l'administration fiscale ?",
            'options' => [
                'pme_societe' => ['title' => 'Dirigeant de PME / Société (SARL, SA, SAS)', 'icon' => 'building'],
                'entrepreneur_liberal' => ['title' => 'Entrepreneur individuel / Profession libérale', 'icon' => 'briefcase'],
                'particulier_patrimoine' => ['title' => 'Particulier avec revenus multiples ou patrimoine à déclarer', 'icon' => 'file-text'],
                'projet_creation' => ['title' => 'Projet en cours de création / Structuration', 'icon' => 'scale'],
            ],
        ],
        2 => [
            'field' => 'comptabilite_declarations',
            'label' => 'Tenue comptable & Déclarations',
            'question' => "Comment sont gérées votre comptabilité et vos déclarations de revenus aujourd'hui ?",
            'max' => 45,
            'options' => [
                'a_jour_verifie' => ['title' => 'Tout est à jour et vérifié mensuellement par un professionnel', 'icon' => 'shield-check', 'points' => 45],
                'a_temps_sans_revue' => ['title' => 'Nous déclarons à temps, mais sans véritable revue stratégique', 'icon' => 'calendar', 'points' => 30],
                'retard_doutes' => ['title' => 'Nous avons du retard ou des doutes sur la conformité de nos livres', 'icon' => 'clock', 'points' => 12],
                'aucune_structure' => ['title' => "Aucune comptabilité structurée n'est encore en place", 'icon' => 'alert-triangle', 'points' => 0],
            ],
        ],
        3 => [
            'field' => 'strategie_optimisation',
            'label' => "Stratégie d'optimisation",
            'question' => 'Avez-vous déjà réalisé un audit pour réduire légalement votre charge fiscale ?',
            'max' => 35,
            'options' => [
                'revisee_annuellement' => ['title' => 'Oui, notre stratégie fiscale est révisée chaque année', 'icon' => 'shield-check', 'points' => 35],
                'sans_optimisation' => ['title' => "Non, nous payons les montants calculés sans chercher d'optimisation légale", 'icon' => 'calculator', 'points' => 12],
                'crainte' => ['title' => 'Nous craignons de mal faire et préférons ne pas toucher aux déclarations', 'icon' => 'alert-triangle', 'points' => 6],
            ],
        ],
        4 => [
            'field' => 'objectif_prioritaire',
            'label' => 'Objectif prioritaire',
            'question' => "Quel est votre besoin le plus urgent aujourd'hui ?",
            'options' => [
                'securiser' => ['title' => 'Sécuriser mon entreprise contre tout risque de contrôle ou redressement', 'icon' => 'shield-check'],
                'reduire' => ['title' => 'Réduire légalement mes impôts et protéger ma trésorerie', 'icon' => 'calculator'],
                'comptabilite' => ['title' => 'Mettre en ordre ma comptabilité et ma tenue de livres', 'icon' => 'file-text'],
                'structurer' => ['title' => 'Structurer juridiquement et financièrement mes affaires', 'icon' => 'building'],
            ],
        ],
    ];

    /** Libellés et messages des 3 niveaux (écran de résultats validé). */
    public const LEVELS = [
        'critique' => [
            'title' => 'Exposition Élevée',
            'message' => 'Votre situation présente des zones de vulnérabilité qui vous exposent à des pénalités ou à une surimposition évitable. Une mise en conformité rapide est recommandée.',
        ],
        'modere' => [
            'title' => 'Conformité Perfectible',
            'message' => "Vos bases existent, mais vous laissez probablement de la trésorerie sur la table faute d'optimisation fiscale légale et de cadrage financier proactif.",
        ],
        'maitrise' => [
            'title' => 'Gestion Maîtrisée',
            'message' => "Votre discipline comptable est solide. Un accompagnement stratégique ponctuel vous permettra de pérenniser vos acquis et d'anticiper les évolutions réglementaires.",
        ],
    ];

    /** @return list<string> */
    public static function values(int $step): array
    {
        return array_keys(self::STEPS[$step]['options']);
    }

    public static function field(int $step): string
    {
        return self::STEPS[$step]['field'];
    }

    public static function optionTitle(int $step, ?string $value): ?string
    {
        return self::STEPS[$step]['options'][$value]['title'] ?? null;
    }

    /** Libellé d'une réponse enregistrée (quel que soit le champ), ou la valeur brute pour les anciens diagnostics. */
    public static function labelFor(string $field, ?string $value): ?string
    {
        foreach (self::STEPS as $step) {
            if ($step['field'] === $field) {
                return $step['options'][$value]['title'] ?? $value;
            }
        }

        return $value;
    }

    public static function points(int $step, ?string $value): int
    {
        return (int) (self::STEPS[$step]['options'][$value]['points'] ?? 0);
    }

    /** Pourcentage obtenu sur une question notée (2 ou 3). */
    public static function percent(int $step, ?string $value): int
    {
        $max = (int) (self::STEPS[$step]['max'] ?? 0);

        return $max > 0 ? (int) round(self::points($step, $value) / $max * 100) : 0;
    }

    public static function score(string $comptabilite, string $strategie): int
    {
        return max(0, min(100, self::BASE_SCORE + self::points(2, $comptabilite) + self::points(3, $strategie)));
    }

    public static function level(int $score): string
    {
        return match (true) {
            $score < 50 => 'critique',
            $score < 80 => 'modere',
            default => 'maitrise',
        };
    }

    /**
     * 3 recommandations, la première répondant à l'objectif prioritaire.
     *
     * @return list<string>
     */
    public static function recommendations(string $profil, string $comptabilite, string $strategie, string $objectif): array
    {
        $list = [];

        $list[] = match ($objectif) {
            'securiser' => "Constituer un dossier de piste d'audit documentant chaque charge déductible avant tout contrôle de la DGI.",
            'reduire' => 'Évaluer les leviers légaux de réduction de votre impôt et de protection de votre trésorerie, adaptés à votre secteur.',
            'comptabilite' => 'Mettre en ordre la tenue de livres SYSCOHADA avec un calendrier de clôture mensuel et un classement probant des pièces.',
            default => 'Structurer juridiquement et financièrement vos activités : statuts OHADA, régime fiscal adapté et tableaux de bord.',
        };

        if (in_array($comptabilite, ['retard_doutes', 'aucune_structure'], true)) {
            $list[] = 'Mettre en conformité la tenue de livres SYSCOHADA avec rapprochement mensuel des pièces justificatives.';
            $list[] = 'Régulariser les télédéclarations DGI (TVA, AIB, IS/IR, TPS) sous encadrement pour stopper les pénalités.';
        } elseif ($comptabilite === 'a_temps_sans_revue') {
            $list[] = 'Instaurer une revue stratégique trimestrielle de vos déclarations avant leur dépôt.';
        }

        if ($strategie !== 'revisee_annuellement') {
            $list[] = "Réaliser un audit d'optimisation fiscale pour activer les déductions et exonérations 100 % légales applicables.";
        }

        $list[] = match ($profil) {
            'projet_creation' => 'Choisir dès la création la forme juridique et le régime fiscal adaptés pour éviter toute requalification.',
            'particulier_patrimoine' => "Centraliser et déclarer l'ensemble de vos revenus et de votre patrimoine pour éviter toute double imposition.",
            'entrepreneur_liberal' => 'Vérifier que votre régime (TPS ou réel) correspond toujours à votre niveau de recettes et de charges.',
            default => 'Mettre en place une revue annuelle des rémunérations de dirigeant et des conventions entre associés.',
        };

        $list[] = "Évaluer les leviers d'optimisation financière et de trésorerie adaptés à votre secteur au Bénin.";

        return array_slice(array_values(array_unique($list)), 0, 3);
    }
}
