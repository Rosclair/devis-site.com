// =============================================================================
// Mirroir JS de api/tarifs.php - SOURCE DE VÉRITÉ pour l'affichage en temps réel.
// Les deux fichiers DOIVENT rester synchronisés.
// Réf. §6.1, §6.2, §8 du cahier des charges.
// =============================================================================

// §6.1 - Configuration des tarifs (FCFA)
export const TARIFS = {
  socle: { min: 50000, max: 100000 },

  options: {
    galerie:      { label: 'Galerie / portfolio',        min: 20000,  max: 35000  },
    blog:         { label: 'Blog / actualités',          min: 50000,  max: 70000  },
    reservation:  { label: 'Prise de RDV / réservation', min: 100000, max: 130000 },
    espaceClient: { label: 'Espace client / connexion',  min: 150000, max: 250000 },
    boutique:     { label: 'Boutique en ligne',          min: 250000, max: 350000 },
    paiement:     { label: 'Paiement en ligne',          min: 100000, max: 150000 },
  },

  pages: {
    '1':   { min: 0,      max: 0      },
    '2-3': { min: 0,      max: 0      },
    '4-6': { min: 60000,  max: 90000  },
    '7+':  { min: 120000, max: 180000 },
  },

  coefficients: {
    bilingue: { label: 'Site bilingue (FR/EN)', facteur: 1.35 },
  },
};

// §6.2 - Algorithme : options + paliers PUIS coefficients
export function estimer(coches = [], palierPages = '2-3') {
  let min = TARIFS.socle.min;
  let max = TARIFS.socle.max;

  for (const cle of coches) {
    if (TARIFS.options[cle]) {
      min += TARIFS.options[cle].min;
      max += TARIFS.options[cle].max;
    }
  }

  // Pages incluses sans supplément pour les sites complets (boutique, réservation, etc.)
  // Un client qui paie pour une boutique ne doit pas payer en plus pour les pages.
  if (classifierSite(coches) === 'vitrine' && TARIFS.pages[palierPages]) {
    min += TARIFS.pages[palierPages].min;
    max += TARIFS.pages[palierPages].max;
  }

  for (const cle of coches) {
    if (TARIFS.coefficients[cle]) {
      min *= TARIFS.coefficients[cle].facteur;
      max *= TARIFS.coefficients[cle].facteur;
    }
  }

  return { min: Math.round(min), max: Math.round(max) };
}

// §8 - Classification vitrine / complet
export function classifierSite(coches = []) {
  const signauxComplet = ['boutique', 'reservation', 'espaceClient', 'paiement'];
  return coches.some(c => signauxComplet.includes(c)) ? 'complet' : 'vitrine';
}

// Formatage FCFA - ex : 360000 → "360 000 FCFA"
export function formatFCFA(amount) {
  return new Intl.NumberFormat('fr-FR').format(amount) + ' FCFA';
}
