<?php

namespace Database\Seeders;

use App\Enums\AppointmentStatus;
use App\Enums\ArticleStatus;
use App\Enums\ContactMessageStatus;
use App\Enums\DiagnosticFollowUpStatus;
use App\Enums\DiagnosticRiskLevel;
use App\Enums\UserRole;
use App\Models\Article;
use App\Models\Diagnostic;
use App\Models\MessageContact;
use App\Models\ParametreCabinet;
use App\Models\Pilier;
use App\Models\RendezVous;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Hash bcrypt fixe de « IfsCabinet2026! » (coût 12) afin que plusieurs instances
     * serverless Vercel partagent exactement le même hash face à AuthenticateSession.
     */
    private const DEFAULT_ADMIN_PASSWORD_HASH = '$2y$12$VGa4cZciid3Tso3Z09Cb4e3IQvyulZhQGRKQfg7r5U5.4qrDAVSPq';

    public function run(): void
    {
        $defaultPassword = (int) config('hashing.bcrypt.rounds', 12) >= 12
            ? self::DEFAULT_ADMIN_PASSWORD_HASH
            : Hash::make('IfsCabinet2026!');

        $admin = User::query()->firstOrCreate(
            ['email' => 'orpheric.tokpo@ifscabinetconseil.com'],
            [
                'name' => 'Orpheric Joris TOKPO',
                'password' => $defaultPassword,
                'role' => UserRole::SuperAdmin,
                'actif' => true,
                'email_verified_at' => now(),
            ]
        );

        User::query()->firstOrCreate(
            ['email' => 'conseil@ifscabinetconseil.com'],
            [
                'name' => 'Collaborateur Fiscal IFS',
                'password' => $defaultPassword,
                'role' => UserRole::Collaborateur,
                'actif' => true,
                'email_verified_at' => now(),
            ]
        );

        User::query()->firstOrCreate(
            ['email' => 'secretariat@ifscabinetconseil.com'],
            [
                'name' => 'Secrétariat IFS',
                'password' => $defaultPassword,
                'role' => UserRole::Secretariat,
                'actif' => true,
                'email_verified_at' => now(),
            ]
        );

        // Structure des 3 piliers : copywriting validé.
        $pillarsData = [
            [
                'code' => '01',
                'titre' => 'Stratégie & Optimisation Fiscale',
                'promesse' => 'Réduire légalement votre charge fiscale et sécuriser durablement vos rapports avec le fisc.',
                'ordre' => 1,
                'services' => [
                    [
                        'slug' => 'conseil-fiscal',
                        'titre' => 'Conseil fiscal',
                        'resume' => 'Audit préventif, optimisation 100 % légale de la charge fiscale et sécurisation des opérations vis-à-vis du Code Général des Impôts.',
                        'description' => 'Revue approfondie de vos flux fiscaux, identification des régimes incitatifs ou déductions légales applicables, et cartographie des risques de redressement avant contrôle DGI.',
                        'ordre' => 1,
                    ],
                    [
                        'slug' => 'declarations-de-revenus',
                        'titre' => 'Déclarations de revenus',
                        'resume' => 'Établissement et télédéclaration rigoureuse des revenus professionnels, fonciers et mobiliers dans les délais légaux.',
                        'description' => 'Gestion complète de vos obligations déclaratives (TVA, AIB, IRPP, IS, retenues à la source et déclarations annuelles) avec calendrier de rappel et vérification des justificatifs.',
                        'ordre' => 2,
                    ],
                    [
                        'slug' => 'imposition-des-petites-entreprises',
                        'titre' => 'Imposition des petites entreprises',
                        'resume' => 'Pilotage de la Taxe Professionnelle Synthétique (TPS) et transition maîtrisée vers le régime réel selon votre chiffre d\'affaires.',
                        'description' => 'Accompagnement dédié aux entrepreneurs individuels, TPE et professions libérales au Bénin pour choisir et maîtriser leur régime d\'imposition sans surtaxation ni irrégularité.',
                        'ordre' => 3,
                    ],
                    [
                        'slug' => 'droit-fiscal',
                        'titre' => 'Droit fiscal',
                        'resume' => 'Assistance documentée lors des contrôles fiscaux, rédaction d\'observations, réclamations contentieuses et recours gracieux.',
                        'description' => 'Défense technique et juridique du contribuable face aux avis de vérification ou notifications de redressement, fondée exclusivement sur les textes légaux et la preuve comptable.',
                        'ordre' => 4,
                    ],
                ],
            ],
            [
                'code' => '02',
                'titre' => 'Comptabilité & Pilotage Financier',
                'promesse' => "Disposer d'une comptabilité irréprochable et d'indicateurs fiables pour décider sans risque.",
                'ordre' => 2,
                'services' => [
                    [
                        'slug' => 'comptabilite',
                        'titre' => 'Comptabilité',
                        'resume' => 'Révision comptable, établissement des états financiers annuels (bilan, compte de résultat, flux) et liasse fiscale.',
                        'description' => 'Production des états financiers conformes au SYSCOHADA révisé, rapprochements bancaires, lettrage des comptes de tiers et préparation complète de la liasse fiscale annuelle.',
                        'ordre' => 1,
                    ],
                    [
                        'slug' => 'tenue-de-livres',
                        'titre' => 'Tenue de livres',
                        'resume' => 'Enregistrement chronologique et classement probant de l\'ensemble des pièces comptables selon le référentiel SYSCOHADA.',
                        'description' => 'Nous structurons la saisie quotidienne ou mensuelle de vos journaux (achats, ventes, banque, caisse, opérations diverses) avec contrôle systématique des pièces justificatives pour garantir une comptabilité opposable lors de tout contrôle.',
                        'ordre' => 2,
                    ],
                    [
                        'slug' => 'conseil-financier',
                        'titre' => 'Conseil financier',
                        'resume' => 'Analyse de trésorerie, prévisionnel d\'exploitation, structuration de financement et tableaux de bord de pilotage dirigeant.',
                        'description' => 'Élaboration de plans de trésorerie, calcul des seuils de rentabilité, montage de dossiers bancaires et suivi mensuel des indicateurs clés de performance.',
                        'ordre' => 3,
                    ],
                ],
            ],
            [
                'code' => '03',
                'titre' => 'Conseil Stratégique & Sécurité Juridique',
                'promesse' => 'Protéger vos intérêts et structurer votre développement sur des bases juridiques solides.',
                'ordre' => 3,
                'services' => [
                    [
                        'slug' => 'conseil-en-affaires',
                        'titre' => 'Conseil en affaires',
                        'resume' => 'Structuration de modèle économique, choix de forme sociétaire (SARL, SA, SAS) et feuille de route de croissance au Bénin.',
                        'description' => 'Cadrage stratégique pour dirigeants locaux et investisseurs de la diaspora : choix du véhicule juridique adapté, prévisions d\'implantation et gouvernance opérationnelle.',
                        'ordre' => 1,
                    ],
                    [
                        'slug' => 'consultation-juridique',
                        'titre' => 'Consultation juridique',
                        'resume' => 'Avis juridiques écrits et cadrage réglementaire préalable sur vos décisions d\'investissement, baux et engagements commerciaux.',
                        'description' => 'Consultations ciblées permettant de mesurer les implications juridiques et fiscales d\'une opération avant signature ou engagement financier.',
                        'ordre' => 2,
                    ],
                    [
                        'slug' => 'droit-des-affaires',
                        'titre' => 'Droit des affaires',
                        'resume' => 'Rédaction de statuts OHADA, pactes d\'associés, secrétariat juridique annuel et sécurisation des contrats commerciaux.',
                        'description' => 'Constitution de sociétés au Bénin, modifications statutaires, tenue des assemblées générales et sécurisation contractuelle des relations avec clients, fournisseurs et associés.',
                        'ordre' => 3,
                    ],
                ],
            ],
        ];

        foreach ($pillarsData as $pillarItem) {
            $services = $pillarItem['services'];
            unset($pillarItem['services']);

            $pilier = Pilier::query()->updateOrCreate(
                ['code' => $pillarItem['code']],
                $pillarItem
            );

            foreach ($services as $serviceItem) {
                Service::query()->updateOrCreate(
                    ['slug' => $serviceItem['slug']],
                    array_merge($serviceItem, [
                        'pilier_id' => $pilier->id,
                        'actif' => true,
                    ])
                );
            }
        }

        $parametres = [
            ['cle' => 'telephone', 'valeur' => '+229 01 96 24 20 24', 'groupe' => 'coordonnees'],
            ['cle' => 'whatsapp', 'valeur' => '2290196242024', 'groupe' => 'coordonnees'],
            ['cle' => 'email_contact', 'valeur' => 'contact@ifscabinetconseil.com', 'groupe' => 'coordonnees'],
            ['cle' => 'notification_email', 'valeur' => 'contact@ifscabinetconseil.com', 'groupe' => 'notifications'],
            ['cle' => 'horaires', 'valeur' => 'Lundi – Vendredi : 08h00 – 18h00 · Samedi : 08h00 – 14h00', 'groupe' => 'coordonnees'],
            ['cle' => 'google_maps_url', 'valeur' => config('cabinet.maps_url'), 'groupe' => 'coordonnees'],
            ['cle' => 'linkedin_url', 'valeur' => 'https://www.linkedin.com/in/orpheric-joris-tokpo-b1ab42211/', 'groupe' => 'reseaux'],
            ['cle' => 'facebook_url', 'valeur' => 'https://www.facebook.com/profile.php?id=61590394178927', 'groupe' => 'reseaux'],
            ['cle' => 'instagram_url', 'valeur' => 'https://www.instagram.com/ifscabinetconseil/', 'groupe' => 'reseaux'],
            ['cle' => 'hero_titre', 'valeur' => "Payez exactement ce que vous devez à l'État.", 'groupe' => 'contenu'],
        ];

        foreach ($parametres as $param) {
            ParametreCabinet::query()->updateOrCreate(['cle' => $param['cle']], $param);
        }

        $articles = [
            [
                'slug' => 'controle-fiscal-dgi-benin-5-pieces-verifiees',
                'titre' => 'Contrôle fiscal DGI au Bénin : les 5 pièces justificatives vérifiées en priorité',
                'categorie' => 'Conformité DGI',
                'extrait' => 'Comment préparer votre dossier comptable et éviter les rejets de charges lors d\'une vérification de comptabilité au Bénin.',
                'contenu' => "Lors d'un contrôle fiscal au Bénin, la majorité des redressements ne proviennent pas d'une intention de fraude, mais d'un défaut de formalisme documentaire.\n\n1. Factures normalisées et mentions obligatoires : toute charge déductible doit être appuyée par une facture conforme.\n2. Rapprochement entre déclarations TVA / AIB et comptabilité SYSCOHADA.\n3. Justificatifs de retenues à la source sur prestations et loyers.\n4. Contrats écrits et procès-verbaux d'assemblée pour les rémunérations et avances.\n5. Conservation ordonnée des états de paie et déclarations sociales.\n\nUn audit préventif annuel permet de corriger ces écarts avant toute notification administrative.",
                'meta_title' => 'Contrôle fiscal DGI au Bénin : 5 pièces clés | IFS Cabinet Conseil',
                'meta_description' => 'Préparez votre entreprise au contrôle fiscal DGI au Bénin : factures normalisées, TVA, AIB, SYSCOHADA et audit préventif 100 % légal.',
                'statut' => ArticleStatus::Publie,
                'published_at' => now()->subDays(12),
                'auteur_id' => $admin->id,
            ],
            [
                'slug' => 'tps-ou-regime-reel-pme-benin',
                'titre' => 'TPS ou Régime du Réel : comment choisir légalement pour votre PME au Bénin',
                'categorie' => 'Fiscalité PME',
                'extrait' => 'Comprendre les seuils, avantages et pièges de la Taxe Professionnelle Synthétique par rapport au régime du réel.',
                'contenu' => "De nombreux entrepreneurs restent par défaut sous un régime fiscal qui ne correspond plus à leur structure de marges.\n\nLa Taxe Professionnelle Synthétique (TPS) simplifie les obligations des petites entreprises en dessous du seuil légal, mais ne permet pas toujours de déduire les charges réelles ou de récupérer la TVA sur investissements importants.\n\nÀ l'inverse, le passage au régime du réel impose une tenue comptable SYSCOHADA irréprochable, mais offre une maîtrise exacte de l'impôt sur le bénéfice réel.\n\nNotre cabinet réalise une simulation chiffrée sur votre compte d'exploitation avant toute option fiscale.",
                'meta_title' => 'TPS ou Régime du Réel au Bénin | IFS Cabinet Conseil',
                'meta_description' => 'Arbitrage fiscal légal entre TPS et Régime du Réel pour PME et entrepreneurs individuels au Bénin.',
                'statut' => ArticleStatus::Publie,
                'published_at' => now()->subDays(6),
                'auteur_id' => $admin->id,
            ],
            [
                'slug' => 'diaspora-beninoise-securiser-investissement-benin',
                'titre' => 'Diaspora béninoise : sécuriser juridiquement et fiscalement votre investissement au Bénin',
                'categorie' => 'Diaspora & Investissement',
                'extrait' => 'Les étapes incontournables pour créer une SARL, acquérir un actif ou piloter un projet au Bénin depuis l\'étranger sans mauvaise surprise.',
                'contenu' => "Investir au Bénin depuis l'étranger exige un double verrou : juridique (statuts OHADA, gouvernance claire, mandats encadrés) et fiscal (immatriculation IFU, suivi déclaratif régulier même en phase de démarrage).\n\nSans suivi local structuré, une société nouvellement créée accumule rapidement des pénalités pour défaut de déclarations néant.\n\nInternational Fisc Solving assure un pilotage complet à distance avec reporting périodique transparent pour la diaspora.",
                'meta_title' => 'Investir au Bénin depuis la diaspora : cadre fiscal | IFS Cabinet Conseil',
                'meta_description' => 'Sécurisez la création de société et la conformité fiscale de vos investissements au Bénin depuis la diaspora.',
                'statut' => ArticleStatus::Publie,
                'published_at' => now()->subDays(2),
                'auteur_id' => $admin->id,
            ],
        ];

        foreach ($articles as $articleData) {
            Article::query()->updateOrCreate(['slug' => $articleData['slug']], $articleData);
        }

        if (Diagnostic::query()->count() === 0) {
            $diagCritique = Diagnostic::query()->create([
                'profil' => 'pme_societe',
                'reponses_json' => [
                    'comptabilite_declarations' => 'retard_doutes',
                    'strategie_optimisation' => 'crainte',
                    'objectif_prioritaire' => 'securiser',
                ],
                'score' => 32,
                'niveau_risque' => DiagnosticRiskLevel::Critique,
                'recommandations_json' => [
                    'Mettre en conformité la tenue de livres SYSCOHADA avec rapprochement mensuel des pièces justificatives.',
                    'Régulariser les télédéclarations DGI (TVA, AIB, IS/IR, TPS) sous encadrement pour stopper les pénalités.',
                    'Auditer votre statut juridique et régime fiscal afin d\'activer des déductions et exonérations 100 % légales.',
                ],
                'nom_prospect' => 'Rodrigue Hounsou',
                'telephone' => '+229 01 97 11 22 33',
                'email' => 'r.hounsou@exemple.bj',
                'statut_suivi' => DiagnosticFollowUpStatus::Nouveau,
            ]);

            RendezVous::query()->create([
                'nom_complet' => 'Rodrigue Hounsou',
                'telephone' => '+229 01 97 11 22 33',
                'email' => 'r.hounsou@exemple.bj',
                'pilier_ou_service' => 'droit-fiscal',
                'diagnostic_id' => $diagCritique->id,
                'date_souhaitee' => now()->next('Monday')->toDateString(),
                'creneau' => '08h30 - 10h30',
                'message' => 'Suite à mon diagnostic (32/100), je souhaite un entretien rapide sur nos échéances DGI.',
                'statut' => AppointmentStatus::EnAttente,
            ]);
        }

        if (MessageContact::query()->count() === 0) {
            MessageContact::query()->create([
                'nom' => 'Aïcha Dossou',
                'telephone' => '+229 01 95 44 55 66',
                'email' => 'aicha.dossou@exemple.bj',
                'objet' => 'Devis tenue comptable annuelle SARL',
                'message' => 'Bonjour, nous créons une SARL de services à Cotonou et souhaitons confier notre tenue de livres et nos déclarations mensuelles à votre cabinet.',
                'statut' => ContactMessageStatus::NonLu,
            ]);
        }
    }
}
