<?php

/*
|--------------------------------------------------------------------------
| Contenu de la page d'accueil — VALEURS PAR DÉFAUT
|--------------------------------------------------------------------------
|
| Le contenu se modifie dans l'admin : Administration → « Contenu du site »
| (coordonnées, bannière & photos, chiffres clés, méthode, témoignages & preuves, FAQ).
| Les valeurs ci-dessous ne servent que tant que rien n'a été enregistré dans l'admin.
|
| ⚠ Témoignages, chiffres de preuve et RCCM / IFU d'exemple sont FICTIFS : ils ne
| s'affichent que si « Afficher les témoignages… » est activé dans l'admin
| (par défaut : uniquement en local, jamais en production).
|
*/

return [

    'show_placeholder_content' => (bool) env(
        'HOME_PUBLISH_PROOF',
        env('APP_ENV', 'production') === 'local'
    ),

    /*
    | Photo de la bannière du hero (facultative). Déposez une photo réelle du cabinet
    | (bureaux, équipe, rendez-vous client…) dans public/images/ puis indiquez son chemin,
    | ex. 'images/hero-cabinet.jpg' — 2400 px de large minimum. Elle sera teintée au bleu IFS.
    | Laissez null pour afficher l'illustration « liasse fiscale » intégrée.
    */
    'hero_image' => 'images/hero-cabinet.jpg',

    /*
    | Section « chiffres » sous le hero. Titre et chapeau rédigés (à relire) ;
    | descriptions des cartes reprises du copywriting validé.
    */
    'stats' => [
        'title' => 'Pourquoi choisir IFS Cabinet Conseil',
        'intro' => 'Une optimisation strictement légale, une expertise qui couvre la fiscalité, la comptabilité et le droit, et un accompagnement pensé pour votre situation.',
        'items' => [
            [
                'icon' => 'shield-check',
                'badge' => 'Légal & Éthique',
                'value' => '100',
                'suffix' => '%',
                'text' => "Des schémas d'optimisation strictement légaux et défendables. Zéro fraude.",
            ],
            [
                'icon' => 'scale',
                'badge' => "Piliers d'Intervention",
                'value' => '3',
                'suffix' => null,
                'text' => 'Fiscalité, Comptabilité et Droit au service de votre sérénité.',
            ],
            [
                'icon' => 'briefcase',
                'badge' => 'Services',
                'value' => '10',
                'suffix' => null,
                'text' => 'Chaque mission est calibrée sur vos réalités opérationnelles.',
            ],
        ],
    ],

    /*
    | Comment se déroule l'accompagnement (contenu réel, à relire).
    */
    'process' => [
        'eyebrow' => 'Notre méthode',
        'title' => 'Comment se déroule votre accompagnement',
        'steps' => [
            [
                'title' => 'Diagnostic Express',
                'text' => 'Vous répondez à 4 questions en ligne et obtenez immédiatement votre score de sécurité fiscale et vos 3 premières recommandations.',
            ],
            [
                'title' => 'Consultation confidentielle',
                'text' => 'Nous analysons ensemble vos documents (statuts, bilans, déclarations, courriers de la DGI) pour identifier vos risques et vos leviers légaux.',
            ],
            [
                'title' => "Plan d'action écrit",
                'text' => 'Vous recevez une feuille de route claire : régularisations à mener, optimisations possibles, calendrier et priorités.',
            ],
            [
                'title' => 'Suivi dans la durée',
                'text' => 'Tenue comptable, déclarations, veille réglementaire et assistance en cas de contrôle, selon la formule retenue.',
            ],
        ],
    ],

    /*
    | FICTIF — À REMPLACER : chiffres de preuve (affichés au-dessus des témoignages).
    */
    'proof' => [
        ['value' => '8 ans', 'label' => "d'expérience en fiscalité béninoise"],
        ['value' => '150+', 'label' => 'entreprises et particuliers accompagnés'],
        ['value' => '40+', 'label' => 'contrôles fiscaux assistés'],
    ],

    /*
    | FICTIF — À REMPLACER : témoignages clients (avec leur accord écrit).
    */
    'testimonials' => [
        'eyebrow' => 'Ils nous font confiance',
        'title' => 'Ce que disent nos clients',
        'items' => [
            [
                'quote' => "Nous étions au réel sans le savoir vraiment et nous payions trop. Après le diagnostic, le cabinet a repris nos déclarations et nous a expliqué chaque ligne. Aujourd'hui nous savons exactement ce que nous devons.",
                'name' => 'A. K.',
                'role' => 'Gérant, SARL de distribution — Cotonou',
            ],
            [
                'quote' => "Avis de vérification reçu un vendredi. Le lundi, le dossier était prêt, les pièces classées et les réponses rédigées. Le contrôle s'est déroulé sans mauvaise surprise.",
                'name' => 'M. D.',
                'role' => 'Directrice administrative, PME de services',
            ],
            [
                'quote' => "J'investis au Bénin depuis Paris. Tout se fait à distance, par WhatsApp et e-mail, avec des explications claires. C'est la première fois que je comprends ma fiscalité.",
                'name' => 'S. A.',
                'role' => 'Investisseur de la diaspora — Paris',
            ],
            [
                'quote' => "Pour l'ouverture de notre filiale à Cotonou, le cabinet a coordonné la création, l'immatriculation et la mise en place de nos obligations fiscales. Notre siège avait un interlocuteur unique et des réponses écrites à chaque question.",
                'name' => 'L. M.',
                'role' => 'Directeur financier, groupe international — filiale au Bénin',
            ],
        ],
    ],

    /*
    | FICTIF — À REMPLACER : références légales du cabinet.
    */
    'legal' => [
        'rccm' => 'RB/COT/XX B XXXXX',
        'ifu' => 'XXXXXXXXXXXXX',
    ],

    /*
    | Questions fréquentes (contenu réel, à relire — aucune promesse de prix ou de délai).
    */
    'faq' => [
        'eyebrow' => 'Questions fréquentes',
        'title' => 'Vos questions, nos réponses',
        'items' => [
            [
                'q' => 'Combien coûte une consultation ?',
                'a' => 'Le tarif dépend de la nature de votre dossier : conseil ponctuel, régularisation ou accompagnement annuel. Il vous est communiqué par écrit avant tout engagement, après un premier échange pour bien comprendre votre besoin. Le Diagnostic Express en ligne est gratuit.',
            ],
            [
                'q' => 'Mes informations restent-elles confidentielles ?',
                'a' => 'Oui. Les informations transmises par le diagnostic, le formulaire ou en consultation servent uniquement à traiter votre demande. Elles ne sont jamais communiquées à des tiers et chaque dossier est traité avec la plus stricte confidentialité.',
            ],
            [
                'q' => "Pouvez-vous m'accompagner à distance ?",
                'a' => "Oui. Les échanges peuvent se faire par téléphone, WhatsApp, e-mail ou visioconférence, et vos documents peuvent être transmis de façon dématérialisée. C'est notamment le cas pour les investisseurs de la diaspora.",
            ],
            [
                'q' => "Accompagnez-vous les entreprises étrangères qui s'implantent au Bénin ?",
                'a' => "Oui. Nous accompagnons les entreprises étrangères à chaque étape de leur implantation : choix de la structure (filiale ou succursale), formalités de création, mise en place de la comptabilité selon le SYSCOHADA et des obligations déclaratives auprès de la DGI, ainsi que l'application des conventions fiscales lorsqu'elles existent. Les échanges avec vos équipes à l'étranger peuvent se faire entièrement à distance.",
            ],
            [
                'q' => 'Que se passe-t-il après le Diagnostic Express ?',
                'a' => "Vous obtenez immédiatement votre score sur 100 et 3 recommandations. Vous pouvez ensuite transférer votre bilan vers une demande de rendez-vous ou en discuter sur WhatsApp : votre interlocuteur part de vos réponses, vous n'avez pas à tout réexpliquer.",
            ],
            [
                'q' => 'Quelle différence avec un comptable classique ?',
                'a' => "Un comptable enregistre et déclare. Le Cabinet IFS SARL assure aussi ce travail, mais l'associe à une lecture fiscale et juridique de votre situation : choix du régime, optimisation légale, sécurisation de vos contrats et assistance en cas de contrôle.",
            ],
            [
                'q' => 'Je viens de recevoir un avis de vérification de la DGI. Que faire ?',
                'a' => "Ne répondez pas dans l'urgence et ne transmettez aucun document sans l'avoir vérifié. Contactez le cabinet au plus vite : nous analysons l'avis, préparons les pièces justificatives et vous assistons dans vos échanges avec l'administration.",
            ],
            [
                'q' => 'Ma comptabilité a du retard. Peut-on régulariser ?',
                'a' => "Oui. Nous reprenons les pièces disponibles, reconstituons les écritures selon le SYSCOHADA et préparons les déclarations manquantes, en commençant par celles qui exposent le plus aux pénalités. Le délai dépend du volume et de l'ancienneté du retard.",
            ],
            [
                'q' => "Accompagnez-vous les créations d'entreprise ?",
                'a' => "Oui : choix de la forme juridique, rédaction des statuts conformes à l'OHADA, choix du régime fiscal et mise en place de la comptabilité dès le démarrage.",
            ],
        ],
    ],

];
