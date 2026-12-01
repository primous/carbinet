# Design System — IFS Cabinet Conseil (International Fisc Solving)

> **Direction artistique :** Minimalisme institutionnel suisse / Fintech éditoriale (*« Swiss Financial Grid »*)
> **Architecture de référence :** Structure éditoriale centrée, cartes télémétriques encadrées, 3 cartes verticales + 4 KPIs, bloc d'autorité 2×2, diptyque 2 colonnes, schéma focal à 4 repères et FAQ accordéon (inspirés des maquettes de référence fournies), strictement traduits dans la palette, les polices et le contenu IFS.
> **Mode :** Clair dominant (`#FFFFFF`) avec sections d'ancrage sombres (`#0A0A0A`)
> **Promesse éditoriale :** *« 100 % légal, zéro fraude »* — autorité calme, rigueur comptable, lisibilité absolue.

---

## 1. Palette & Règle de répartition 60 / 20 / 15 / 5

| Rôle | Token CSS (`@theme`) | Hex | Usage strict |
| --- | --- | --- | --- |
| Fond principal (60 %) | `--color-bg` | `#FFFFFF` | Fond global, cartes, formulaires |
| Surface claire (60 %, avec parcimonie) | `--color-surface` | `#F8FAFC` | Alternance de sections, fonds de tableaux, champs |
| Noir / Encre principale (15 %) | `--color-ink` | `#0A0A0A` | Titres, texte fort, sections d'ancrage pleine largeur (Le Problème, Rendez-vous, footer), boutons secondaires |
| Encre secondaire (15 %) | `--color-ink-soft` | `#52525B` | Corps de texte secondaire, chapeaux, descriptions |
| Neutre atténué (15 %) | `--color-muted` | `#71717A` | Métadonnées, horodatages, labels monospace |
| Bordure structurelle (15 %) | `--color-line` | `#E4E4E7` | Grilles `1px`, séparateurs, contours de cartes |
| Secondaire hover (15 %) | `--color-secondary-hover` | `#27272A` | Survol des boutons et surfaces `#0A0A0A` |
| Primaire — Identité (20 %) | `--color-primary` | `#1B72D6` | Aplats de marque (bandeau de chiffres, panneau du diagnostic, aplat du hero, carte pilier mise en avant), pastilles d'icônes, boutons secondaires de marque, logo, liens actifs, focus ring, Filament |
| Primaire hover | `--color-primary-hover` | `#1459AC` | Survol primaire et texte bleu sur fond `#EFF6FF` |
| Teinte bleu pâle | `--color-tint-blue` | `#EFF6FF` | Fond de mise en avant d'onglet/badge informatif |
| Accent conversion (≤ 5 %) | `--color-accent` | `#FF6B00` | CTA principal du Hero, soumission RDV, point `●` actif, alertes risque élevé |
| Accent hover | `--color-accent-hover` | `#E05E00` | Survol du CTA `#FF6B00` |
| Teinte orange pâle | `--color-tint-orange` | `#FFF7ED` | Fond d'alerte modérée / notice diagnostique |
| Sémantique — Conforme (score) | `--color-success` | `#16A34A` | Tracé SVG de jauge `/100` (graphique ≥ 3:1) |
| Sémantique — Conforme (texte) | `--color-success-text` | `#15803D` | Libellé textuel du score conforme sur fond blanc |
| Sémantique — Critique (score) | `--color-danger` | `#DC2626` | Tracé SVG et alerte critique du score `< 50/100` |

### Répartition stricte
- **60 %** : `#FFFFFF` (dominant) et `#F8FAFC` (avec parcimonie, pour ne pas diluer les contrastes).
- **20 %** : `#1B72D6` en **aplats de marque** avec texte `#FFFFFF` pur uniquement (jamais de blanc translucide ni de gris sur bleu). Jamais en texte courant sur fond blanc (utiliser `#1459AC`).
- **15 %** : `#0A0A0A` en sections d'ancrage pleine largeur + `#52525B`, `#71717A`, `#E4E4E7` pour la structure typographique et les bordures.
- **5 % max** : `#FF6B00` — signature : CTA prioritaires (texte `#0A0A0A`), soulignement de la phrase-clé du hero, points `●` des badges. **Un seul élément orange fort visible par écran** ; jamais en grande surface.
- **Rythme de l'accueil** : blanc → bleu → noir → blanc → blanc → blanc (carte bleue) → noir → footer noir. Jamais deux sections sombres ou bleues pleine largeur consécutives.

### Règles de contraste vérifiées (WCAG 2.1 AA)
- `#0A0A0A` sur `#FFFFFF` : **19,80 : 1** (AAA)
- `#52525B` sur `#FFFFFF` : **7,73 : 1** (AAA)
- `#71717A` sur `#FFFFFF` / `#F8FAFC` : **4,83 : 1** / **4,62 : 1** (AA)
- `#1B72D6` sur `#FFFFFF` (et `#FFFFFF` sur `#1B72D6`) : **4,75 : 1** (AA) — sur aplat bleu, texte `#FFFFFF` pur, 13 px minimum.
- `#1459AC` sur `#FFFFFF` (et `#FFFFFF` sur `#1459AC`) : **6,88 : 1** (AA/AAA)
- `#0A0A0A` SemiBold sur `#FF6B00` / `#E05E00` : **6,93 : 1** / **5,44 : 1** (AA/AAA) — **texte `#FFFFFF` interdit sur `#FF6B00` (2,86 : 1) et `#D95500` (4,00 : 1)**.
- Sur fond `#EFF6FF` (`tint-blue`), utiliser `#1459AC` (**6,32 : 1**) ou `#0A0A0A` — **jamais `#1B72D6` (4,36 : 1)**.
- Sur fond sombre `#0A0A0A`, utiliser `#FFFFFF` (**19,80 : 1**), `#E4E4E7` (**15,60 : 1**) ou `#FF6B00` (**6,93 : 1**) — **jamais `#1B72D6` en texte courant (4,17 : 1)**.
- Score sémantique `/100` : `#16A34A` (**3,30 : 1**) réservé au tracé SVG de la jauge ou chiffre ≥ 24 px ; tout libellé texte associé sur blanc utilise `#15803D` (**5,02 : 1**) ou `#0A0A0A`. `#DC2626` sur blanc atteint **4,83 : 1** (AA).

---

## 2. Typographie

- **Police unique : Geist Sans** (auto-hébergée via `@fontsource/geist-sans`, graisses `400`, `500`, `600`, `700`), en remplacement de Poppins. La Geist Mono a été retirée (jugée trop « technique ») : badges, surtitres, numéros d'étape, scores, horaires et téléphones sont en Geist Sans (`font-sans`), avec majuscules et léger interlettrage pour les surtitres.

### Échelle typographique fluide
| Rôle | Taille (`clamp` / Tailwind) | Interligne | Chasse (`letter-spacing`) | Graisse |
| --- | --- | --- | --- | --- |
| `H1` | `clamp(2.4rem, 4.8vw, 3.85rem)` | `1.08` | `-0.03em` | `600` |
| `H2` | `clamp(1.75rem, 3vw, 2.5rem)` | `1.12` | `-0.025em` | `600` |
| `H3` | `clamp(1.25rem, 1.8vw, 1.5rem)` | `1.25` | `-0.015em` | `600` |
| Chapeau | `1.125rem` (`18px`) | `1.6` | `0` | `400` |
| Corps (`body`) | `1rem` (`16px` min) | `1.6` | `0` | `400` (max `65ch`–`75ch`) |
| Petit texte | `0.875rem` (`14px`) | `1.5` | `0` | `400` / `500` |
| Eyebrow / Badge | `0.75rem` (`12px`, Geist Sans) | `1.4` | `0.06em` | `500` / `600` |

---

## 3. Espacements, Grille & Règles de composition (inspirées de `inspiration.jpeg`)

- **Conteneur (`components/layout/container.blade.php`) :** largeur max `1280px` (`max-w-7xl`), marges latérales `px-4 sm:px-6 lg:px-8`.
- **Échelle d'espacement :** multiples stricts de `4px` (`gap-4`, `p-6`, `p-8`).
- **Rythme vertical des sections :** `py-16 md:py-24`.
- **Navbar institutionnelle :** barre blanche `bg-bg border-b border-line`, logo à gauche, liens centrés avec filet actif fin (`#1B72D6`) sous/à côté du lien courant, bloc téléphone/horaires compact sur très grand écran (`xl`), bouton CTA `#0A0A0A` à droite.
- **Hero sombre architectural :** cadre sombre `#0A0A0A` (`rounded-[var(--radius-card)] border border-secondary-hover swiss-grid-bg-dark`) inséré dans un pourtour blanc `bg-bg`, doté d'un rail vertical `01 — 04` sur grand écran, split 60/40 (éditorial + double CTA à gauche, maquette UI blanche Bilan Fiscal à droite) et repère de défilement en pied de cadre.
- **Bloc Identité & Fondateur + Métriques :** fond blanc `#FFFFFF` en 2 colonnes 50/50 (eyebrow, H2, rangée de 3 grands chiffres typographiques + CTA à gauche ; composition en quinconce du portrait réel et d'une carte engagement avec sceau `100 % LÉGAL` à droite).
- **Grille Piliers & Services sur ancrage sombre :** section `#0A0A0A` avec en-tête split (titre à gauche, sélecteur d'onglets `01 / 02 / 03` à droite) et cartes bordées `1px` ; l'état actif utilise `bg-primary` (`#1B72D6`, jamais `#FF6B00` en grande surface).
- **Bento Problème Unique :** grille asymétrique 50/50 sur fond clair `#FFFFFF` (bento `2×2` à gauche : 1 carte d'ancrage sombre `#0A0A0A` + 3 cartes failles fiscales ; panneau de synthèse / accès diagnostic à droite).
- **Articles SEO 3 colonnes :** en-tête split + grille 3 colonnes de cartes bordées `1px` avant le bloc Rendez-vous.
- **Rayons (`@theme`) :** `--radius-badge: 4px`, `--radius-control: 8px`, `--radius-card: 12px`, `--radius-panel: 28px` (réservé ; l'accueil actuel utilise `--radius-card`).
- **Accueil (`components/home/*`) :** hero « bannière » plein écran arrondi (`--radius-panel`) sur fond bleu `#1B72D6` : visuel teinté (photo `config('home.hero_image')` passée au bleu, sinon illustration « liasse fiscale » en traits blancs), barre de navigation transparente en verre posée dessus (`<x-layout.app :overlayNav="true">`, redevient blanche au défilement), badge et boutons pilule (orange plein + verre), pastilles de preuves en verre, nom de marque géant rogné par le bas → chiffres (panneau blanc) → Le Problème (noir) → Diagnostic → Méthode (bleu) → Fondateur → Témoignages (noir, masqués en production tant que fictifs) → Piliers → Ressources → FAQ → Rendez-vous (noir, carte Google Maps au clic) → footer. Verre = `bg-secondary/25` + `border-white/25` + `backdrop-blur-md` (texte blanc lisible ≥ 4.5:1). **Le copywriting de l'accueil est figé : ne pas le reformuler.**
- **Pages intérieures :** même langage que l'accueil. En-tête commun `<x-layout.page-hero>` (bannière bleue arrondie, menu en verre via `:overlayNav="true"`, fil d'Ariane en verre, H1 très gras) → sections blanches `py-20 md:py-28`, colonne de contenu `max-w-[72rem]`, colonne de lecture `max-w-[42rem]`–`[44rem]` à interlignage `1.75` → fin de page `<x-ui.cta-panel>` (panneau noir arrondi, bouton orange pilule à rond noir). FAQ : `<x-ui.faq-list :items>`. Carte Google : `<x-ui.map>`. Pied de page : panneau noir arrondi (inset) reprenant le copywriting validé.
- **Ombres :** aucune ombre portée lourde ; hiérarchie par bordure `1px solid var(--color-line)` et `--shadow-card: 0 1px 2px rgba(10, 10, 10, 0.04)`.
- **Zones tactiles :** minimum `44×44px` sur tous les boutons, liens mobiles et contrôles.

---

## 4. Mouvement & États interactifs

- **Durées :** `150ms–250ms` (`cubic-bezier(0.22, 1, 0.36, 1)`) pour hover/focus ; `300ms` transitions d'étapes et cartes ; `600ms` entrées `.reveal` (`opacity` et `transform` uniquement, via `x-intersect.once`).
- **Hero immédiat :** aucun délai d'animation bloquant sur le Hero.
- **Accessibilité (`prefers-reduced-motion: reduce`) :** toutes les transitions, animations de jauge et `.reveal` sont désactivées.
- **États obligatoires sur tout composant interactif :** `hover`, `focus-visible` (`outline: 2px solid var(--color-primary); outline-offset: 2px;`), `active`, `disabled` (`opacity-50 pointer-events-none`), `loading` (`wire:loading`).

---

## 5. Architecture des composants & Iconographie

- **Iconographie :** SVG inline géométrique uniquement (`stroke-width="1.5"`, `stroke="currentColor"`, `fill="none"`). Zéro emoji dans l'UI.
- **Logos locaux (`public/images/`) :** `logo.png`, `logo-ifs.svg`, `logo-ifs-dark.svg`.
- **Composants `ui/*` :** `button`, `badge`, `card`, `section-heading`, `field`, `alert`, `accordion`, `icon`, `map`, `cta-panel`, `faq-list`.
- **Composants `layout/*` :** `app`, `navbar`, `footer`, `container`, `section`, `seo`, `page-hero`.
- **Composants `home/*` :** `hero`, `stats`, `problem`, `diagnostic`, `process`, `founder`, `testimonials`, `pillars`, `articles`, `faq`, `appointment` (sections de l'accueil, réutilisées sur les pages intérieures).
- **Administration (Filament) :** même charte — Geist Sans, bleu `#1B72D6`, rayons 8 / 12 / 28 px, écran de connexion sur bannière bleue (`resources/css/filament/admin/theme.css`). Interface en français (`APP_LOCALE=fr`, `lang/fr`).
- **Contenu modifiable sans développeur :** page admin « Contenu du site » (`app/Filament/Pages/ContenuSite.php`) → coordonnées & réseaux (lus partout via `$cabinet`, `App\Support\CabinetSettings`), titre et photo de la bannière, portrait du fondateur, chiffres clés, méthode, témoignages & preuves (interrupteur de publication), FAQ (`App\Support\HomeContent`). Diagnostic : questions, barème et messages dans `App\Support\DiagnosticQuestions` (copywriting validé).
- **Page de contrôle :** `/styleguide` (`resources/views/pages/styleguide.blade.php`) pour vérifier tokens, contrastes et composants à `375 / 768 / 1280 px`.

---

## 6. Interdits absolus

1. **Aucun dégradé** (aplat franc et bordures `1px` uniquement).
2. **Aucune couleur hors palette** (pas de rouge/doré/violet décoratif ni classes Tailwind par défaut).
3. **Jamais deux boutons `#1B72D6` et `#FF6B00` côte à côte** : un seul CTA orange `#FF6B00` par écran ; le CTA secondaire utilise `#0A0A0A` ou contour neutre.
4. **Aucun emoji** dans les titres, boutons ou listes d'interface.
5. **Aucune photo stock générique** ni CDN externe (polices et images 100 % locales).
6. **Aucune valeur hexadécimale en dur** dans les vues Blade (`bg-primary`, `text-ink`, `border-line`, etc. uniquement).
7. **Aucun style global `<style>` dans les composants** et aucune importation de `resources/css/app.css` dans le thème Filament (`resources/css/filament/admin/theme.css`).
