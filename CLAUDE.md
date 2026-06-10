# devis_sites.com - Formulaire multi-étapes de devis

Tunnel de vente + formulaire de qualification de prospects, marché camerounais.
Double objectif : (1) ancrage prix via un devis standard, (2) collecte du brief pour générer une maquette personnalisée avec Claude Code.

## Document de référence UNIQUE

**`Logique_Metier_Formulaire_Devis.md`** - à respecter intégralement et à relire avant toute décision.

Sections critiques à ne jamais déroger :
- **§ 5** - 6 étapes exactes du parcours (accueil + étapes 1–6 + résultat)
- **§ 6** - Tarification FCFA : socle, options, paliers de pages, coefficients
- **§ 12** - Dashboard admin : champs, sauvegarde progressive, exports PDF
- **§ 14** - Règles absolues (ancrage, jamais de remise dans le formulaire, tap > saisie, bilingue, etc.)

## Stack technique

| Couche | Technologie |
|--------|-------------|
| Frontend | React + Vite (Node requis uniquement pour le build) |
| Backend | PHP natif, servi par Apache/XAMPP |
| Base de données | MySQL (via XAMPP) |

## Architecture des dossiers

```
devis_sites.com/
├── frontend/   React + Vite - formulaire multi-étapes + page résultat
├── api/        PHP - endpoints REST : save_lead, get_leads, export_pdf
├── db/         schema.sql - structure MySQL des leads et du dashboard
└── CLAUDE.md   (ce fichier)
```

## Règles de développement

- L'estimation s'affiche côté client (JS pur, fichier `tarifs.js`) - pas de round-trip serveur pour le calcul en temps réel.
- La sauvegarde progressive s'effectue à chaque clic « Continuer » via un appel API silencieux.
- Jamais de prix réduit / Pack Lancement visible dans le formulaire ou les exports.
- Tout le parcours est bilingue FR/EN, langue choisie à l'accueil et propagée.
- Design mobile-first : tap (chips, cartes, cases) prioritaire sur la saisie clavier.
