-- =============================================================================
-- devis_sites.com - Schéma base de données
-- Réf. : Logique_Metier_Formulaire_Devis.md §12.1, §12.2, §12.3
-- Compatible : MySQL 5.7+ / MariaDB 10.3+ (XAMPP)
-- Encodage  : utf8mb4 (support émojis et caractères spéciaux)
-- =============================================================================

CREATE DATABASE IF NOT EXISTS devis_sites
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE devis_sites;

-- =============================================================================
-- TABLE : leads
-- Chaque ligne = un prospect ayant démarré le formulaire.
-- Créée dès le premier "Continuer" avec statut "incomplet" (§12.2).
-- Mise à jour silencieuse à chaque étape suivante.
-- =============================================================================

CREATE TABLE IF NOT EXISTS leads (

  -- -------------------------------------------------------------------------
  -- Clé primaire & identité de session
  -- -------------------------------------------------------------------------
  id                    INT UNSIGNED      NOT NULL AUTO_INCREMENT,

  -- UUID généré côté frontend au chargement de l'accueil.
  -- Permet de retrouver le lead d'une session même sans cookie serveur.
  session_uuid          CHAR(36)          NOT NULL,

  PRIMARY KEY (id),
  UNIQUE KEY uq_session_uuid (session_uuid),


  -- -------------------------------------------------------------------------
  -- Étape 1 - L'entreprise (§5.1)
  -- -------------------------------------------------------------------------
  nom_entreprise        VARCHAR(200)      NULL DEFAULT NULL,
  secteur               VARCHAR(100)      NULL DEFAULT NULL   -- valeur de la liste déroulante
    COMMENT 'Restauration, Commerce, BTP... ou "Autre"',
  secteur_precise       VARCHAR(200)      NULL DEFAULT NULL   -- champ conditionnel si secteur = "Autre"
    COMMENT 'Saisie libre si secteur = Autre',
  ville                 VARCHAR(100)      NULL DEFAULT NULL   -- valeur de la liste déroulante
    COMMENT 'Yaoundé, Douala... ou "Autre ville"',
  ville_precise         VARCHAR(200)      NULL DEFAULT NULL   -- champ conditionnel si ville = "Autre ville"
    COMMENT 'Saisie libre si ville = Autre ville',
  description           TEXT             NULL DEFAULT NULL
    COMMENT 'En une phrase : que faites-vous, et pour qui ?',


  -- -------------------------------------------------------------------------
  -- Étape 2 - Le périmètre (§5.2)
  -- -------------------------------------------------------------------------
  objectif_principal    VARCHAR(100)      NULL DEFAULT NULL
    COMMENT 'Chip unique : Être trouvé sur Google, Inspirer confiance, etc.',

  -- Tableau des cases cochées sérialisé en JSON.
  -- Valeurs possibles : "galerie", "blog", "boutique", "reservation",
  --                     "espaceClient", "bilingue"
  -- Ex : ["galerie","bilingue"]
  options               JSON             NULL DEFAULT NULL
    COMMENT 'Cases cochées étape 2 (JSON array)',

  palier_pages          ENUM('1','2-3','4-6','7+')
                                          NULL DEFAULT NULL
    COMMENT 'Chip pages : 1 | 2-3 | 4-6 | 7+',


  -- -------------------------------------------------------------------------
  -- Valeurs calculées (tarification §6)
  -- -------------------------------------------------------------------------
  ancrage_min           INT UNSIGNED      NULL DEFAULT NULL
    COMMENT 'Borne basse de la fourchette en FCFA',
  ancrage_max           INT UNSIGNED      NULL DEFAULT NULL
    COMMENT 'Borne haute de la fourchette en FCFA (accentuée visuellement)',
  type_site             ENUM('vitrine','complet')
                                          NULL DEFAULT NULL
    COMMENT 'Calculé selon §8 : vitrine si galerie/blog seuls, complet sinon',


  -- -------------------------------------------------------------------------
  -- Étape 3 - Le contenu à valoriser (§5.3)
  -- -------------------------------------------------------------------------
  services_phares       TEXT             NULL DEFAULT NULL
    COMMENT 'Vos 3 à 5 services ou produits phares (saisie libre, fortement incité)',
  differenciation       TEXT             NULL DEFAULT NULL
    COMMENT 'Ce qui vous différencie (optionnel)',
  action_prioritaire    VARCHAR(50)       NULL DEFAULT NULL
    COMMENT 'Chip : M''appeler, Demander un devis, Acheter, Réserver, Me trouver',


  -- -------------------------------------------------------------------------
  -- Étape 4 - Le style visuel (§5.4)
  -- -------------------------------------------------------------------------
  style_choisi          VARCHAR(50)       NULL DEFAULT NULL
    COMMENT 'Ambiance : Élégant, Minimaliste, Coloré, Naturel, Corporate, Accessible, Luxe, À discuter',
  couleurs              VARCHAR(300)      NULL DEFAULT NULL
    COMMENT 'Couleurs préférées / charte (optionnel)',
  urls_reference        TEXT             NULL DEFAULT NULL
    COMMENT 'URL(s) de sites appréciés (optionnel, peut en contenir plusieurs)',
  logo                  ENUM('oui','non') NULL DEFAULT NULL
    COMMENT 'Chip : le prospect dispose-t-il d''un logo ?',


  -- -------------------------------------------------------------------------
  -- Étape 5 - Le cadre (§5.5)
  -- -------------------------------------------------------------------------
  avancement_contenu    ENUM('oui','en_partie','pas_encore')
                                          NULL DEFAULT NULL
    COMMENT 'Textes, photos et logo disponibles ?',
  budget                ENUM(
                          'moins_150k',
                          '150k_300k',
                          '300k_600k',
                          '600k_plus',
                          'ne_sait_pas'
                        )                 NULL DEFAULT NULL
    COMMENT 'Budget approximatif déclaré',
  echeance              ENUM('urgent','1_3_mois','pas_de_date')
                                          NULL DEFAULT NULL
    COMMENT 'Horizon de réalisation souhaité',


  -- -------------------------------------------------------------------------
  -- Étape 6 - Coordonnées / capture du lead (§5.6)
  -- -------------------------------------------------------------------------
  prenom_nom            VARCHAR(200)      NULL DEFAULT NULL,
  whatsapp              VARCHAR(30)       NULL DEFAULT NULL
    COMMENT 'Canal principal - numéro format international recommandé',
  email                 VARCHAR(254)      NULL DEFAULT NULL,
  meilleur_moment       ENUM('matin','apres_midi','soir')
                                          NULL DEFAULT NULL
    COMMENT 'Chip optionnel : moment préféré pour être contacté',
  consentement          TINYINT(1)        NOT NULL DEFAULT 0
    COMMENT '1 = case cochée obligatoire avant envoi (§5.6)',


  -- -------------------------------------------------------------------------
  -- Suivi automatique (§12.1, §12.2, §12.3)
  -- -------------------------------------------------------------------------
  langue                ENUM('fr','en')   NOT NULL DEFAULT 'fr'
    COMMENT 'Langue choisie à l''accueil - indique aussi dans quelle langue recontacter',

  -- Dernière étape atteinte : 0 = accueil, 1–6 = étapes, 7 = résultat affiché.
  -- Mis à jour à chaque "Continuer" - permet §12.3 (taux de passage par étape).
  derniere_etape_atteinte
                        TINYINT UNSIGNED  NOT NULL DEFAULT 0
    COMMENT '0=accueil | 1–6=étapes | 7=résultat. Sert aux stats de tunnel §12.3',

  statut                ENUM(
                          'incomplet',        -- défaut : lead partiel, pas encore l'étape 6
                          'nouveau',          -- étape 6 validée, non traité
                          'maquette_envoyee', -- maquette transmise sur WhatsApp
                          'relance',          -- en cours de relance
                          'signe',            -- contrat signé
                          'mort'              -- sans suite
                        )                 NOT NULL DEFAULT 'incomplet'
    COMMENT 'Passe de incomplet → nouveau dès l''étape 6 validée (§12.2)',

  date_creation         DATETIME          NOT NULL DEFAULT CURRENT_TIMESTAMP
    COMMENT 'Horodatage de la première requête (ouverture formulaire)',

  -- Renseignée à la validation de l'étape 6 (passage incomplet → nouveau).
  date_soumission       DATETIME          NULL DEFAULT NULL
    COMMENT 'Horodatage de soumission complète (étape 6 validée)',

  derniere_relance      DATETIME          NULL DEFAULT NULL
    COMMENT 'Renseigné manuellement dans le dashboard après chaque contact',


  -- -------------------------------------------------------------------------
  -- Index utiles pour le dashboard et les requêtes fréquentes
  -- -------------------------------------------------------------------------
  INDEX idx_statut              (statut),
  INDEX idx_derniere_etape      (derniere_etape_atteinte),
  INDEX idx_date_creation       (date_creation),
  INDEX idx_whatsapp            (whatsapp),
  INDEX idx_secteur             (secteur),
  INDEX idx_ville               (ville)

) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Un lead par session de formulaire - sauvegarde progressive §12.2';


-- =============================================================================
-- VUE : tunnel_stats
-- Compte les leads ayant atteint chaque étape (§12.3).
-- Indicateur clé : arrivées_N ÷ arrivées_(N-1) = taux de passage.
-- =============================================================================

CREATE OR REPLACE VIEW tunnel_stats AS
SELECT
  0  AS etape, 'Accueil'       AS label, COUNT(*) AS arrivees FROM leads WHERE derniere_etape_atteinte >= 0
UNION ALL
SELECT 1, 'Étape 1 - Entreprise',    COUNT(*) FROM leads WHERE derniere_etape_atteinte >= 1
UNION ALL
SELECT 2, 'Étape 2 - Périmètre',     COUNT(*) FROM leads WHERE derniere_etape_atteinte >= 2
UNION ALL
SELECT 3, 'Étape 3 - Contenu',       COUNT(*) FROM leads WHERE derniere_etape_atteinte >= 3
UNION ALL
SELECT 4, 'Étape 4 - Style',         COUNT(*) FROM leads WHERE derniere_etape_atteinte >= 4
UNION ALL
SELECT 5, 'Étape 5 - Cadre',         COUNT(*) FROM leads WHERE derniere_etape_atteinte >= 5
UNION ALL
SELECT 6, 'Étape 6 - Coordonnées',   COUNT(*) FROM leads WHERE derniere_etape_atteinte >= 6
UNION ALL
SELECT 7, 'Résultat affiché',         COUNT(*) FROM leads WHERE derniere_etape_atteinte >= 7;
