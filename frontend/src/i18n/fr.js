// Textes FR - couvre §5.0 à §5.8 du cahier des charges.
// Clé de référence : toujours modifier cette version en premier.
export default {
  // Navigation transversale (§5.8)
  continuer:      'Continuer',
  precedent:      '← Précédent',
  voir_estimation:'Voir mon estimation',
  etape:          'Étape',
  sur:            'sur',
  calcul:         'Je calcule votre estimation…',
  chargement:     '…',
  erreur_requis:  'Veuillez faire un choix pour continuer.',

  // §5.0 - Accueil
  accueil: {
    titre:      'Votre site web, estimé en 2 minutes.',
    sous_titre: 'Répondez à quelques questions simples et recevez tout de suite une estimation claire de votre projet.',
    bonus:      'En bonus, je crée gratuitement une maquette de votre futur site, rien que pour vous. Quelques projets seulement cette semaine.',
    badges:     ['Gratuit', 'Sans engagement'],
    badges_aria:'Engagements',
    cta:        'Commencer',
    preuves_label: 'Ils nous ont fait confiance',
    preuves_items: [
      { valeur: '12+', label: 'sites livrés' },
      { valeur: '4,9/5', label: 'satisfaction client' },
      { valeur: '100 %', label: 'délai respecté' },
    ],
  },

  // §5.1 - Étape 1
  step1: {
    titre:      'Parlons de votre activité.',
    sous_titre: 'Pour bien démarrer, dites-m\'en un peu plus sur vous.',
    secteurs: [
      'Restauration', 'Commerce / boutique', 'Artisanat',
      'Beauté / bien-être', 'BTP / immobilier', 'Santé',
      'Éducation / formation', 'Services pro', 'Mode',
      'Tech', 'Association / ONG', 'Autre',
    ],
    villes: [
      'Yaoundé', 'Douala', 'Bafoussam', 'Bamenda', 'Garoua',
      'Maroua', 'Bertoua', 'Ngaoundéré', 'Buea', 'Kribi', 'Limbe', 'Autre ville',
    ],
    label_nom:          'Nom de l\'entreprise / marque',
    label_secteur:      'Secteur d\'activité',
    label_secteur_autre:'Précisez votre secteur',
    label_description:  'En une phrase : que faites-vous, et pour qui ?',
    label_ville:        'Votre ville',
    label_ville_autre:  'Précisez votre ville',
    placeholder_nom:    'Ex : Resto Akwa, Salon Gloria…',
    placeholder_desc:   'Ex : Je vends des vêtements pour femmes à Douala.',
  },

  // §5.2 - Étape 2
  step2: {
    titre:      'De quoi avez-vous besoin ?',
    sous_titre: 'Cochez ce qui vous intéresse. Votre estimation s\'ajuste automatiquement.',
    label_objectif:    'Votre objectif principal ?',
    sublabel_objectif: 'Pour orienter le ton de votre site.',
    label_options:     'Options à ajouter',
    label_pages:           'Combien de pages ?',
    sublabel_pages:        'Une page = une section : Accueil, Services, Contact… Un site de 2–3 pages est déjà inclus.',
    pages_incluses_notice: 'Pages comprises dans votre option — aucun supplément.',
    label_inclus:      'Toujours inclus',
    label_estimation:  'Estimation en direct',
    mention_estimation:'Estimation indicative',
    objectifs: [
      { cle: 'google',    label: 'Être trouvé sur Google' },
      { cle: 'confiance', label: 'Inspirer confiance' },
      { cle: 'contacts',  label: 'Recevoir plus de contacts' },
      { cle: 'vente',     label: 'Vendre en ligne' },
      { cle: 'rdv',       label: 'Prendre des RDV' },
      { cle: 'export',    label: 'Toucher des clients hors Cameroun' },
      { cle: 'image',     label: 'Renforcer mon image de marque' },
    ],
    options: [
      { cle: 'galerie',      label: 'Galerie / portfolio' },
      { cle: 'blog',         label: 'Blog / actualités' },
      { cle: 'reservation',  label: 'Prise de RDV / réservation' },
      { cle: 'espaceClient', label: 'Espace client / connexion' },
      { cle: 'boutique',     label: 'Boutique en ligne' },
      { cle: 'paiement',     label: 'Paiement en ligne' },
      { cle: 'bilingue',     label: 'Site bilingue (FR / EN)' },
    ],
    paliers: [
      { cle: '1',   label: '1 page' },
      { cle: '2-3', label: '2–3' },
      { cle: '4-6', label: '4–6' },
      { cle: '7+',  label: '7+' },
    ],
    inclus: [
      'Design responsive',
      'Formulaire de contact',
      'Lien WhatsApp',
      'Mise en ligne accompagnée',
      '1 révision incluse',
    ],
  },

  // §5.3 - Étape 3
  step3: {
    titre:      'Qu\'est-ce qui vous démarque ?',
    sous_titre: 'Ces réponses me servent à créer une maquette qui parle vraiment de vous.',
    label_services:   'Vos 3 à 5 services ou produits phares',
    hint_services:    'Plus vous m\'en dites, plus votre maquette sera juste',
    label_diff:       'Ce qui vous différencie de vos concurrents',
    badge_diff:       'Optionnel',
    label_action:     'L\'action prioritaire du visiteur',
    actions: [
      { cle: 'appeler',  label: 'M\'appeler' },
      { cle: 'devis',    label: 'Demander un devis' },
      { cle: 'acheter',  label: 'Acheter' },
      { cle: 'reserver', label: 'Réserver' },
      { cle: 'trouver',  label: 'Me trouver' },
    ],
    placeholder_services:'Ex : Plats cuisinés, Service traiteur, Livraison à domicile',
    placeholder_diff:    'Ex : Ingrédients locaux, délai 48h, service sur mesure',
  },

  // §5.4 - Étape 4
  step4: {
    titre:      'À quoi doit ressembler votre site ?',
    sous_titre: 'Donnez-moi une direction - je m\'occupe du reste.',
    label_ambiance:  'Choisissez l\'ambiance',
    label_couleurs:  'Couleurs préférées ou imposées par la charte',
    badge_couleurs:  'Optionnel',
    label_refs:      '1 ou 2 sites que vous aimez (URL)',
    badge_refs:      'Optionnel mais très utile',
    label_logo:      'Avez-vous un logo ?',
    ambiances: [
      { cle: 'elegant',     label: 'Élégant',     desc: 'Sombre & raffiné' },
      { cle: 'minimaliste', label: 'Minimaliste', desc: 'Clair & aéré' },
      { cle: 'colore',      label: 'Coloré',       desc: 'Dynamique & vif' },
      { cle: 'naturel',     label: 'Naturel',      desc: 'Chaleureux, tons terreux' },
      { cle: 'corporate',   label: 'Corporate',    desc: 'Sérieux & pro' },
      { cle: 'accessible',  label: 'Accessible',   desc: 'Doux & invitant' },
      { cle: 'luxe',        label: 'Luxe',         desc: 'Premium haut de gamme' },
      { cle: 'discuter',    label: 'À discuter',   desc: 'Je fais confiance au designer' },
    ],
    logo_chips: [
      { cle: 'oui', label: 'Oui' },
      { cle: 'non', label: 'Non' },
    ],
    placeholder_couleurs: 'Ex : vert et or, bleu marine…',
    placeholder_refs:     'https://exemple.com',
  },

  // §5.5 - Étape 5
  step5: {
    titre:      'Votre cadre.',
    sous_titre: 'Pour vous proposer la solution la plus juste.',
    label_contenu:  'Avez-vous déjà vos textes, photos et logo ?',
    label_budget:   'Votre budget approximatif',
    label_echeance: 'Pour quand ?',
    contenu_chips: [
      { cle: 'oui',        label: 'Oui' },
      { cle: 'en_partie',  label: 'En partie' },
      { cle: 'pas_encore', label: 'Pas encore' },
    ],
    budget_chips: [
      { cle: 'moins_150k', label: '< 150k Fcfa' },
      { cle: '150k_300k',  label: '150k–300k Fcfa' },
      { cle: '300k_600k',  label: '300k–600k Fcfa' },
      { cle: '600k_plus',  label: '600k+ Fcfa' },
      { cle: 'ne_sait_pas',label: 'Je ne sais pas encore' },
    ],
    echeance_chips: [
      { cle: 'urgent',       label: 'Urgent' },
      { cle: '1_3_mois',     label: '1 à 3 mois' },
      { cle: 'pas_de_date',  label: 'Pas de date fixe' },
    ],
  },

  // §5.6 - Étape 6
  step6: {
    titre:      'Dernière étape : où vous envoyer tout ça ?',
    sous_titre: 'Je vous transmets votre estimation et votre maquette personnalisée.',
    label_nom:        'Prénom / Nom',
    label_whatsapp:   'Numéro WhatsApp',
    label_email:      'Email',
    label_moment:     'Meilleur moment pour vous joindre',
    label_consentement:'J\'accepte que ces informations servent à me recontacter pour mon projet. Aucune donnée ne sera vendue ou partagée.',
    confidentialite:  'Vos informations restent strictement confidentielles.',
    badge_moment:     'Optionnel',
    moment_chips: [
      { cle: 'matin',     label: 'Matin' },
      { cle: 'apres_midi',label: 'Après-midi' },
      { cle: 'soir',      label: 'Soir' },
    ],
    placeholder_nom:  'Votre prénom et nom',
    placeholder_wa:   '+237 6XX XXX XXX',
    placeholder_email:'vous@exemple.com',
  },

  // §5.7 - Résultat
  resultat: {
    titre:          'Voici l\'estimation de votre projet.',
    label_fourchette:'Votre estimation personnalisée',
    mention:        'Estimation indicative. Le devis final est défini ensemble, après échange.',
    type_vitrine:   'Site vitrine',
    type_complet:   'Site complet',
    recap_titre:    'Votre site inclura :',
    confirmation:   'Vos coordonnées sont bien enregistrées.',
    promesse_avant: 'Je prépare maintenant votre maquette personnalisée et je vous recontacte sur WhatsApp avant le',
    frais_titre:    'À noter, en plus du site :',
    frais_detail:   'Nom de domaine 12 000–17 000 FCFA/an · Hébergement 30 000–60 000 FCFA/an',
    pages_suffix:   'pages',
    devise:         'FCFA',
  },

  // Messages d'erreur guidants (§5.8)
  erreurs: {
    champ_requis:       'Ce champ m\'aide à mieux vous conseiller.',
    whatsapp_invalide:  'Vérifiez votre numéro - c\'est là que j\'enverrai votre maquette.',
    email_invalide:     'Cet email semble incomplet.',
    consentement:       'Cochez cette case pour que je puisse vous recontacter.',
  },
};
