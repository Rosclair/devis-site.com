<?php
// =============================================================================
// Logique de tarification - Réf. §6.1, §6.2, §8 du cahier des charges.
// Ce fichier est la SOURCE DE VÉRITÉ côté serveur.
// Le frontend maintient une copie JS identique (frontend/src/tarifs.js) pour
// l'affichage en temps réel ; les deux doivent rester synchronisés.
// =============================================================================

// §6.1 - Configuration des tarifs (FCFA, marché camerounais 2025)
const TARIFS = [
    // Socle : site vitrine de base 2–3 pages incluses
    // (responsive, formulaire contact, lien WhatsApp, mise en ligne, 1 révision)
    'socle' => ['min' => 50000, 'max' => 100000],

    // Options additives : chaque case cochée ajoute sa fourchette.
    // NB : pas de "présentation / services" - inclus dans le socle (§6.1).
    'options' => [
        'galerie'      => ['label' => 'Galerie / portfolio',        'min' => 20000,  'max' => 35000],
        'blog'         => ['label' => 'Blog / actualités',          'min' => 50000,  'max' => 70000],
        'reservation'  => ['label' => 'Prise de RDV / réservation', 'min' => 100000, 'max' => 130000],
        'espaceClient' => ['label' => 'Espace client / connexion',  'min' => 150000, 'max' => 250000],
        'boutique'     => ['label' => 'Boutique en ligne',          'min' => 250000, 'max' => 350000],
        'paiement'     => ['label' => 'Paiement en ligne',          'min' => 100000, 'max' => 150000],
    ],

    // Paliers de pages : "1" et "2-3" sont inclus dans le socle (montant = 0).
    // Seuls "4-6" et "7+" ajoutent un montant.
    'pages' => [
        '1'   => ['min' => 0,      'max' => 0],
        '2-3' => ['min' => 0,      'max' => 0],
        '4-6' => ['min' => 60000,  'max' => 90000],
        '7+'  => ['min' => 120000, 'max' => 180000],
    ],

    // Coefficients multiplicatifs : appliqués AU TOTAL, après toutes les additions.
    'coefficients' => [
        'bilingue' => ['label' => 'Site bilingue (FR/EN)', 'facteur' => 1.35],
    ],
];

// §6.2 - Algorithme de calcul
// @param array  $coches      Clés des options cochées, ex : ['galerie', 'bilingue']
// @param string $palierPages '1' | '2-3' | '4-6' | '7+'
// @return array              ['min' => int, 'max' => int] en FCFA
function estimer(array $coches, string $palierPages): array
{
    $min = TARIFS['socle']['min'];
    $max = TARIFS['socle']['max'];

    // 1. Options fixes cochées (additif)
    foreach ($coches as $cle) {
        if (isset(TARIFS['options'][$cle])) {
            $min += TARIFS['options'][$cle]['min'];
            $max += TARIFS['options'][$cle]['max'];
        }
    }

    // 2. Palier de pages : gratuit pour les sites complets (pas de double tarification)
    if (classifierSite($coches) === 'vitrine' && isset(TARIFS['pages'][$palierPages])) {
        $min += TARIFS['pages'][$palierPages]['min'];
        $max += TARIFS['pages'][$palierPages]['max'];
    }

    // 3. Coefficients multiplicatifs - APRÈS toutes les additions (§6.3)
    foreach ($coches as $cle) {
        if (isset(TARIFS['coefficients'][$cle])) {
            $min *= TARIFS['coefficients'][$cle]['facteur'];
            $max *= TARIFS['coefficients'][$cle]['facteur'];
        }
    }

    return [
        'min' => (int) round($min),
        'max' => (int) round($max),
    ];
}

// §8 - Classification vitrine / complet
// Signaux "complet" : boutique, réservation, espace client, ou bilingue.
// Tout le reste → vitrine.
function classifierSite(array $coches): string
{
    $signauxComplet = ['boutique', 'reservation', 'espaceClient', 'paiement'];
    foreach ($signauxComplet as $signal) {
        if (in_array($signal, $coches, true)) {
            return 'complet';
        }
    }
    return 'vitrine';
}
