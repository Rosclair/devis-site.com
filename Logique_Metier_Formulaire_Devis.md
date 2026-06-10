# Formulaire multi-étapes de devis - Logique métier complète

> Document de référence unique pour la conception du formulaire de génération de devis et de
> qualification des prospects (sites internet). Marché cible : **Cameroun**.
> Objectif double : **(1)** produire une estimation de devis qui sert d'ancrage,
> **(2)** collecter le minimum d'informations pour générer une maquette avec Claude Code.
>
> Dans ce document, le **design** et le **copywriting** ne sont pas traités à part : ils sont
> intégrés directement dans la logique de chaque écran (section 5). La section 3 pose l'ADN
> visuel et éditorial commun, appliqué ensuite partout.

---

## 1. Vision d'ensemble

Le formulaire n'est pas un simple collecteur d'informations. C'est **la porte d'entrée d'un
tunnel de vente** dont la mécanique repose sur quatre leviers psychologiques :

1. **L'ancrage** - l'estimation affichée devient le prix de référence dans la tête du prospect.
2. **La maquette-aimant** - dès que le prospect voit son site avec son nom et ses couleurs, il le possède mentalement.
3. **La réciprocité** - devis gratuit + maquette gratuite : on donne avant de demander.
4. **L'urgence justifiée** - une offre limitée avec une vraie raison transforme « je vais réfléchir » en « je décide maintenant ».

**Ordre sacré du tunnel :** `devis (ancrage) → maquette (désir) → offre limitée (décision)`.
Jamais le prix de l'offre avant la maquette.

Le formulaire produit à lui seul les **deux premiers leviers** : l'estimation = l'ancrage ;
les champs « contenu » et « style » = la matière pour la maquette.

**Principe de conception fondateur - le formulaire EST ta première maquette.** Le prospect
ne peut pas encore juger tes sites : il juge l'objet qu'il a sous les yeux. Chaque détail soigné
lui dit « si son formulaire est aussi propre, imagine mon site ». La qualité du contenant
devient la preuve du savoir-faire. On ne décore pas : on **exécute parfaitement**. C'est
pourquoi le design et les textes sont traités comme partie intégrante de la logique métier,
pas comme une couche cosmétique ajoutée après.

---

## 2. Principe directeur sur le prix

Tension à résoudre : on veut des devis **abordables, à la portée de tous**, mais la stratégie
exige d'**ancrer haut** puis d'offrir un prix de lancement.

| Élément | Rôle | Où il apparaît |
|---|---|---|
| **Devis du formulaire** | Le prix standard = l'ANCRE. Crédible, prix réel du marché. | Page de résultat (automatique) |
| **Pack Lancement** | Le prix abordable = l'offre limitée. | En conversation (WhatsApp / terrain), APRÈS la maquette |

> **Règle absolue :** l'affordabilité ne s'affiche **jamais** dans le formulaire.
> Montrer un prix cassé tout de suite détruit l'ancrage et fait croire soit à une arnaque,
> soit à un travail bâclé. Le formulaire montre le prix sérieux ; le vendeur offre l'aubaine
> après le « waouh » de la maquette.

---

## 3. ADN visuel & éditorial (appliqué à tous les écrans)

Ces principes sont communs à l'ensemble du parcours. Ils sont rappelés et déclinés
concrètement dans chaque écran de la section 5.

**Parti pris visuel - « premium accessible ».** Ni luxe froid ni low-cost. Fond clair et
respirant, beaucoup d'espace blanc, **une seule couleur d'accent** forte et personnelle.
Éviter les défauts qui sentent le template (dégradé violet SaaS, cartes à ombres molles
partout). Choisir un accent qui a du sens pour le positionnement camerounais - vert profond,
ocre/terre, ou bleu nuit confiant - et s'y tenir. Cet accent revient sur le bouton actif, la
barre de progression et les cases cochées : c'est ce qui crée l'identité.

**Typographie - elle porte 80 % du sérieux.** Une police d'**affichage** à caractère pour les
titres d'étape (pas l'Arial par défaut) + une police de **lecture** neutre et lisible pour les
champs. Hiérarchie nette : grand titre, sous-titre discret, labels clairs. Ce seul contraste fait
passer le formulaire d'« amateur » à « studio ».

**Mouvement - dosé.** Transition fluide entre étapes (glissement léger), micro-animation
quand l'estimation évolue, retour visuel net au clic d'une case. Une ou deux interactions
mémorables ; le reste calme. Trop d'animations = effet gadget qui décrédibilise.

**Barre de progression - un outil de réassurance.** Elle dit « c'est court, tu maîtrises ton
temps ». Compteur honnête (« Étape 3 sur 6 »), animée en douceur. Réduit l'angoisse de
l'effort et augmente la complétion.

**Légèreté & zéro friction (contrainte centrale).** Le formulaire doit être le plus léger
possible : privilégier le **tap (chips, cartes, cases)** à la saisie clavier, **éviter le scroll**
autant que possible, et faire que **chaque écran ne fasse qu'une seule chose**. Champs
assez grands pour le tactile (la majorité remplit sur **mobile**), focus clavier visible.

**Signaux de confiance, sans surcharge.** Mention « gratuit, sans engagement » dès l'accueil ;
2–3 mini-preuves (logos de réalisations, une phrase de témoignage) sur l'accueil ou le
résultat ; cadenas / « vos infos restent confidentielles » près du champ WhatsApp (friction
maximale). Sur un marché où la méfiance à l'arnaque est réelle, ces signaux débloquent la
saisie des coordonnées.

**Ton éditorial.** Direct, chaleureux, rassurant. Vouvoiement, phrases courtes, zéro jargon.
Les boutons disent l'action réelle (« Voir mon estimation », jamais « Soumettre »). Les
messages d'erreur **guident** au lieu de gronder.

---

## 4. Architecture du parcours

Trois types d'écrans. **Seules les 6 étapes comptent dans la barre de progression** (« X/6 »).
L'accueil et le résultat l'encadrent sans être numérotés.

```
[ ACCUEIL ]  →  [ ÉTAPE 1/6 ] ... [ ÉTAPE 6/6 ]  →  [ RÉSULTAT ]
  (intro)            (barre de progression)            (result)
   hors étape                                          hors étape
```

| Type d'écran | Barre de progression ? | Rôle dans le tunnel |
|---|---|---|
| `intro` (accueil) | Non | Réciprocité : annonce le double cadeau |
| `step` (×6) | Oui (X/6) | Capture : ancrage + matière maquette |
| `result` (résultat) | Non | Ancrage révélé + capture du lead |

---

## 5. Le parcours écran par écran

Chaque écran est décrit comme un tout : **rôle métier**, **textes exacts (copy)**, **champs**,
**notes de design**, et **ce qu'il alimente** (estimation, brief maquette, dashboard).

### 5.0 - Accueil *(hors étapes)*

**Rôle métier :** donner envie de commencer, fixer les attentes, déclencher la réciprocité.

**Copy :**
- Titre : « Votre site web, estimé en 2 minutes. »
- Sous-titre : « Répondez à quelques questions simples et recevez tout de suite une estimation claire de votre projet. »
- Bonus : « 🎁 En bonus, je crée gratuitement une maquette de votre futur site, rien que pour vous. Quelques projets seulement cette semaine. »
- Réassurance : « Gratuit · Sans engagement · 2 minutes »
- Bouton : **[ Commencer ]**

**Design :** héros épuré, accent unique sur le bouton, sélecteur de langue **FR / EN** discret
en haut, 2–3 mini-preuves de réalisations en bas. Un seul appel à l'action.

**Alimente :** rien (écran d'entrée). Pose la promesse réciprocité.

---

### 5.1 - Étape 1/6 · L'entreprise

**Rôle métier :** poser le ton, le vocabulaire et le contexte local de la maquette.

**Copy :**
- Titre : « Parlons de votre activité. »
- Sous-titre : « Pour bien démarrer, dites-m'en un peu plus sur vous. »
- Bouton : **[ Continuer ]**

**Champs :**
- **Nom de l'entreprise / marque** - saisie libre
- **Secteur d'activité** - liste déroulante : Restauration · Commerce / boutique · Artisanat · Beauté / bien-être · BTP / immobilier · Santé · Éducation / formation · Services pro · Mode · Tech · Association / ONG · Autre
  - ➕ **Si « Autre » :** un petit champ texte conditionnel apparaît (« Précisez votre secteur »).
- **En une phrase : que faites-vous, et pour qui ?** - saisie libre courte
- **Votre ville** - liste déroulante : Yaoundé · Douala · Bafoussam · Bamenda · Garoua · Maroua · Bertoua · Ngaoundéré · Buea · Kribi · Limbe · Autre ville
  - ➕ **Si « Autre ville » :** un petit champ texte conditionnel apparaît (« Précisez votre ville »).

**Design :** deux listes déroulantes pour éviter la frappe ; seuls deux champs texte courts.
Le champ « Autre » ne s'affiche qu'à la sélection correspondante (une saisie, uniquement pour
la minorité concernée) - on récupère ainsi le secteur/la ville exacts sans alourdir le reste.
Tout tient sans scroll.

**Alimente :** brief maquette (secteur, description) + dashboard (secteur, ville).

---

### 5.2 - Étape 2/6 · Le périmètre

**Rôle métier :** déterminer l'ancrage et le type de site (vitrine / complet). C'est **l'étape
qui fixe le prix**.

**Copy :**
- Titre : « De quoi avez-vous besoin ? »
- Sous-titre : « Cochez ce qui vous intéresse. Votre estimation s'ajuste automatiquement. »
- Sous-label objectif : « Pour orienter le ton de votre site. »
- Sous-label pages : « Une page = une section : Accueil, Services, Contact… Un site de 2–3 pages est déjà inclus. »
- Bouton : **[ Continuer ]**

**Champs :**
- **Votre objectif principal ?** - chips, **choix unique**, en tête d'étape :
  `📍 Être trouvé sur Google` · `💼 Inspirer confiance` · `📞 Recevoir plus de contacts` · `🛒 Vendre en ligne` · `📅 Prendre des RDV` · `🌍 Toucher des clients hors Cameroun` · `🏢 Renforcer mon image de marque`
- Options (cases à cocher) : Galerie / portfolio · Blog / actualités · Boutique en ligne · Prise de RDV / réservation · Espace client / connexion · Site bilingue (FR / EN)
- **Combien de pages ?** - chips, 4 paliers : `1 page` · `2–3` · `4–6` · `7+`
  *(les paliers `1 page` et `2–3` sont inclus dans le socle ; seuls `4–6` et `7+` ajoutent un montant)*
- **Bande « Toujours inclus »** - cards grisées, ✓ ambre, **non cliquables** : ✓ Design responsive · ✓ Formulaire de contact · ✓ Lien WhatsApp · ✓ Mise en ligne accompagnée · ✓ 1 révision incluse
- 💰 **Estimation en direct : 100 000 – 150 000 FCFA** *(s'anime à chaque case, sans aucun commentaire de prix)*

**Design :** chips et cases en tap, aucune saisie. L'objectif principal (choix unique) ouvre
l'étape et sert le ton de la maquette **sans rien faire payer**. L'estimation s'anime à chaque
sélection (le total qui bouge fait le travail d'ancrage **en silence**), avec le **haut de
fourchette mis en avant visuellement**. La case « présentation / services » a été supprimée :
ces pages sont incluses dans le socle, et seul le palier de pages fait évoluer le volume - plus
de double comptage. La bande « Toujours inclus » est de la réassurance de valeur, pas un
champ : la garder compacte pour ne pas créer de scroll.

**Alimente :** estimation (options + paliers de pages) + classification vitrine/complet + brief
maquette (objectif, sections à inclure) + dashboard (objectif, options, pages, ancrage, type).

---

### 5.3 - Étape 3/6 · Le contenu à valoriser

**Rôle métier :** transformer une maquette générique en maquette qui parle vraiment du
métier du prospect. C'est ici qu'on récupère la matière éditoriale.

**Copy :**
- Titre : « Qu'est-ce qui vous démarque ? »
- Sous-titre : « Ces réponses me servent à créer une maquette qui parle vraiment de vous. »
- Bouton : **[ Continuer ]**

**Champs :**
- **Vos 3 à 5 services ou produits phares** - saisie libre, *fortement incité* (label d'aide : « Plus vous m'en dites, plus votre maquette sera juste »)
- **Ce qui vous différencie de vos concurrents** - saisie libre, *optionnel*
- **L'action prioritaire du visiteur** - chips : `M'appeler` · `Demander un devis` · `Acheter` · `Réserver` · `Me trouver`

**Design :** « services phares » est mis en avant et incité (sans bloquer), pour préserver la
légèreté tout en maximisant la qualité de la maquette ; « différenciation » reste optionnel ;
l'action prioritaire est en chips (tap). Pour qui ne veut pas écrire, la complétion se fait sur
WhatsApp.

**Filet de secours :** si « services phares » est laissé vide, Claude Code part d'un **gabarit
typique du secteur** déclaré à l'étape 1. La maquette reste personnalisée par défaut - jamais
générique au point de casser la maquette-aimant.

**Alimente :** brief maquette (services, différenciation, action prioritaire = call-to-action).

---

### 5.4 - Étape 4/6 · Le style visuel

**Rôle métier :** donner une direction artistique exploitable directement par Claude Code.
Les aperçus sont eux-mêmes une **démonstration de savoir-faire**.

**Copy :**
- Titre : « À quoi doit ressembler votre site ? »
- Sous-titre : « Donnez-moi une direction - je m'occupe du reste. »
- Bouton : **[ Continuer ]**

**Champs :**
- **Choisissez l'ambiance** - 8 cartes avec aperçu visuel CSS :
  - 🌙 **Élégant** - sombre & raffiné
  - ☁️ **Minimaliste** - clair & aéré
  - 🎨 **Coloré** - dynamique & vif
  - 🌿 **Naturel** - chaleureux, tons terreux
  - 📐 **Corporate** - sérieux & pro
  - 😊 **Accessible** - doux & invitant
  - ✨ **Luxe** - premium haut de gamme
  - 💬 **À discuter** - je fais confiance au designer
- **Couleurs préférées ou imposées par la charte** - optionnel
- **1 ou 2 sites que vous aimez (URL)** - optionnel mais très utile
- **Avez-vous un logo ?** - chips : `Oui` · `Non`

**Design :** **seul écran où un léger scroll vertical est accepté.** Chaque carte est un mini
aperçu (gradient / motif CSS) + label + description courte. La carte « À discuter » enlève la
paralysie du choix. Sélection au tap, halo d'accent sur la carte choisie.

**Alimente :** brief maquette (ambiance, couleurs, références, logo).

---

### 5.5 - Étape 5/6 · Votre cadre

**Rôle métier :** pré-qualifier le prospect et préparer la conversation commerciale.

**Copy :**
- Titre : « Votre cadre. »
- Sous-titre : « Pour vous proposer la solution la plus juste. »
- Bouton : **[ Continuer ]**

**Champs (100 % chips, aucune saisie, aucun scroll) :**
- **Avez-vous déjà vos textes, photos et logo ?** - chips : `Oui` · `En partie` · `Pas encore`
- **Votre budget approximatif** - chips : `< 150k` · `150k–300k` · `300k–600k` · `600k+` · `Je ne sais pas encore`
- **Pour quand ?** - chips : `Urgent` · `1 à 3 mois` · `Pas de date fixe`

**Design :** trois questions, toutes en chips, écran dense mais rapide (quelques taps).
Fusion volontaire de « contenu disponible » + « budget & délai » pour rester à 6 étapes
sans gonfler artificiellement un écran.

**Alimente :** dashboard (avancement contenu, budget, échéance) + discours commercial.

---

### 5.6 - Étape 6/6 · Coordonnées *(capture du lead)*

**Rôle métier :** capturer le lead **avant** d'afficher l'estimation - on garde le contact même
si le prospect ne lit pas le résultat jusqu'au bout.

**Copy :**
- Titre : « Dernière étape : où vous envoyer tout ça ? »
- Sous-titre : « Je vous transmets votre estimation et votre maquette personnalisée. »
- Bouton : **[ Voir mon estimation ]**

**Champs :**
- **Prénom / Nom** - saisie libre
- **Numéro WhatsApp** 🔒 - *champ prioritaire, canal de toute la suite du tunnel.* Mention : « Vos informations restent strictement confidentielles. »
- **Email** - saisie libre
- **Meilleur moment pour vous joindre** - chips, optionnel : `Matin` · `Après-midi` · `Soir`
- ☑️ **Consentement (obligatoire)** : « J'accepte que ces informations servent à me recontacter pour mon projet. Aucune donnée ne sera vendue ou partagée. »

**Design :** cadenas et mention de confidentialité directement sous le champ WhatsApp
(moment de friction maximale). Consentement clair et lisible, pas en petit gris ; bloquant
avant l'envoi.

**Alimente :** dashboard (nom, WhatsApp, email, moment, langue, consentement).

---

### 5.7 - Résultat *(hors étapes - l'ancrage, jamais de prix réduit)*

**Rôle métier :** poser l'ancre et promettre la suite. Dernier moment de preuve visuelle.

**Copy :**
- Titre : « Voici l'estimation de votre projet. »
- Fourchette (gros, animée, **haut mis en avant**) : **360 000 – 540 000 FCFA**
- Sous-fourchette : « Estimation indicative. Le devis final est défini ensemble, après échange. »
- Type : « Type de projet : site complet » *(ou : site vitrine)*
- Récap : « Votre site inclura : [options cochées + nombre de pages] »
- Confirmation : « ✅ Vos coordonnées sont bien enregistrées. »
- Promesse datée : « Je prépare maintenant votre maquette personnalisée et je vous recontacte sur WhatsApp **avant [jour précis].** »
- Frais à part : « À noter, en plus du site : nom de domaine 7 000–12 000 FCFA/an · hébergement 20 000–60 000 FCFA/an. »

**Design :** révélation soignée de la fourchette (le chiffre qui s'assemble), avec le **haut de
fourchette accentué visuellement** (taille / couleur d'accent) - c'est lui l'ancre dont on est
fier, pas le plancher. Les fourchettes sont **resserrées** (rapport max/min ≈ 1,5) pour
crédibiliser l'ancrage. Récap visuel propre des options, frais récurrents affichés **à part** pour
ne pas gonfler la fourchette. Si l'écran est beau, le prospect arrive en conversation déjà
convaincu.

> **Ne jamais faire ici :** annoncer une remise, un prix réduit, ou le Pack Lancement.
> Cet écran ne fait que poser l'ancre. L'offre vient après, en conversation. La promesse
> « avant [jour précis] » crée le **rendez-vous de retour** du tunnel - toujours une vraie date.

---

### 5.8 - Microcopie transversale *(c'est elle qui fait « pro »)*

- **Boutons :** « Continuer » à chaque étape, « Voir mon estimation » à la fin (jamais « Soumettre »).
- **Retour :** « ← Précédent » discret.
- **Progression :** « Étape 3 sur 6 ».
- **Chargement du résultat :** « Je calcule votre estimation… »
- **Erreurs qui guident, pas qui grondent :**
  - Champ vide requis : « Ce champ m'aide à mieux vous conseiller. »
  - WhatsApp invalide : « Vérifiez votre numéro - c'est là que j'enverrai votre maquette. »
  - Email invalide : « Cet email semble incomplet. »
  - Consentement non coché : « Cochez cette case pour que je puisse vous recontacter. »

---

## 6. Logique de tarification (FCFA - marché camerounais)

Tarifs calibrés sur le créneau **freelance / accessible** (référence marché 2025 : site vitrine
basique 50 000–150 000 FCFA ; site PME 200 000–600 000 FCFA). **Valeurs de départ
ajustables** - toute la logique tient dans un seul fichier de config.

### 6.1 Fichier de configuration

```js
const TARIFS = {
  // Socle : site vitrine de base 2–3 PAGES INCLUSES, responsive, formulaire contact, lien WhatsApp
  // (fourchette resserrée, rapport max/min = 1,5)
  socle: { min: 100000, max: 150000 },

  // Options additives : chaque case cochée ajoute sa fourchette (toutes en rapport ≈ 1,5)
  // NB : pas de "présentation / services" - ces pages sont incluses dans le socle.
  options: {
    galerie:       { label: "Galerie / portfolio",             min: 30000,  max: 45000  },
    blog:          { label: "Blog / actualités",               min: 50000,  max: 75000  },
    boutique:      { label: "Boutique en ligne",               min: 200000, max: 300000 },
    reservation:   { label: "Prise de RDV / réservation",      min: 100000, max: 150000 },
    espaceClient:  { label: "Espace client / connexion",       min: 160000, max: 240000 },
  },

  // Paliers de pages (chips étape 2) : additif. "1 page" et "2-3" = INCLUS dans le socle (0).
  pages: {
    "1":    { min: 0,      max: 0      },
    "2-3":  { min: 0,      max: 0      },
    "4-6":  { min: 60000,  max: 90000  },
    "7+":   { min: 120000, max: 180000 },
  },

  // Coefficients multiplicatifs : appliqués au TOTAL, pas additifs
  coefficients: {
    bilingue: { label: "Site bilingue (FR/EN)", facteur: 1.35 },
  },
};
```

### 6.2 Algorithme de calcul

```js
function estimer(coches, palierPages) {
  let min = TARIFS.socle.min;
  let max = TARIFS.socle.max;

  // 1. Options fixes cochées
  for (const cle of coches) {
    if (TARIFS.options[cle]) {
      min += TARIFS.options[cle].min;
      max += TARIFS.options[cle].max;
    }
  }

  // 2. Palier de pages
  if (TARIFS.pages[palierPages]) {
    min += TARIFS.pages[palierPages].min;
    max += TARIFS.pages[palierPages].max;
  }

  // 3. Coefficients À LA FIN (sur le total)
  for (const cle of coches) {
    if (TARIFS.coefficients[cle]) {
      min *= TARIFS.coefficients[cle].facteur;
      max *= TARIFS.coefficients[cle].facteur;
    }
  }

  return { min: Math.round(min), max: Math.round(max) };
}
```

### 6.3 Règle d'or des deux types d'options

- **Options additives** (boutique, galerie, paliers de pages…) : montant fixe ajouté au total.
- **Coefficients multiplicatifs** (bilingue…) : pourcentage sur l'ensemble.

> On additionne **d'abord** tout, **puis** on applique le coefficient. Le bilingue coûte plus
> cher sur un gros site que sur une simple page : le coefficient capture cette proportionnalité
> automatiquement.

### 6.4 Affichage

- Toujours une **fourchette arrondie** (« 360 000 – 540 000 FCFA »), jamais un chiffre sec.
- Fourchettes **resserrées** (rapport max/min ≈ 1,5) pour crédibiliser l'ancrage.
- **Haut de fourchette accentué visuellement** : c'est l'ancre dont on est fier, pas le plancher.
- Petite animation sur le total à chaque case cochée, **sans commentaire de prix**.
- Mention « estimation indicative » systématique.
- Frais récurrents affichés séparément : domaine 7 000–12 000 FCFA/an · hébergement 20 000–60 000 FCFA/an.

---

## 7. Exemples de simulation

**A - Site vitrine simple** · socle + galerie, 2–3 pages (incluses)
- Min : 100 000 + 30 000 + 0 = **130 000**
- Max : 150 000 + 45 000 + 0 = **195 000**
- → **130 000 – 195 000 FCFA**, site **vitrine** *(rapport 1,5)*

**B - Site complet** · socle + boutique, 4–6 pages
- Min : 100 000 + 200 000 + 60 000 = **360 000**
- Max : 150 000 + 300 000 + 90 000 = **540 000**
- → **360 000 – 540 000 FCFA**, site **complet** *(rapport 1,5)*

**C - Avec bilingue** · socle + boutique + bilingue, 4–6 pages
- Sous-total fixe : 360 000 – 540 000
- × 1,35 : **486 000 – 729 000 FCFA**, site **complet**

---

## 8. Classification vitrine / complet

| Signaux | Verdict |
|---|---|
| Galerie et/ou blog uniquement ; 2–3 pages ; budget modéré | **Site vitrine** |
| Présence de boutique, réservation, espace client, bilingue, ou connexion externe | **Site complet** |

Astuce : attribuer un score à chaque option de l'étape 2 pour automatiser le verdict affiché
sur la page de résultat.

---

## 9. Justification du coefficient dans le devis final

Le coefficient « ×1,35 » est **interne**. Il ne doit **jamais** apparaître tel quel. Dans le devis,
on le traduit en **ligne concrète avec un montant en FCFA**.

**Formulation client (exemple) :**

> **Gestion bilingue (FR/EN)** - adaptation de l'ensemble du site : duplication des pages,
> intégration des traductions, sélecteur de langue, configuration technique (URLs et
> référencement par langue) - *montant = écart entre total avec et sans coefficient*

**Justification orale si demandée :**

> « Le coût du bilingue dépend du volume du site : chaque page doit être dupliquée, traduite
> et maintenue dans chaque langue. Plus le site est riche, plus ce travail est important - c'est
> pourquoi il est calculé en proportion du projet plutôt qu'à prix fixe. »

**Structure du devis final :** postes fixes d'abord (montant chacun), postes proportionnels en
dernier, avec la note : « Certaines prestations sont estimées proportionnellement à la taille
du projet. »

---

## 10. Brief pour la génération de maquette (Claude Code)

Les étapes 1, 2, 3 et 4 forment le brief. On concatène automatiquement les réponses en un
prompt structuré. Gabarit :

```
Crée une maquette de site web pour l'entreprise suivante.

CONTEXTE
- Entreprise : {nom_entreprise}
- Secteur : {secteur}  (si "Autre" : {secteur_precise})
- Ville : {ville}  (si "Autre" : {ville_precise})
- Description : {phrase_activite}
- Objectif principal : {objectif_principal}

PÉRIMÈTRE (sections à inclure)
{liste_options_cochees}
- Nombre de pages : {palier_pages}

CONTENU À METTRE EN AVANT
- Services / produits phares : {services_phares}
  (si vide : générer un contenu typique du secteur {secteur})
- Argument différenciant : {argument}
- Action prioritaire du visiteur : {action_prioritaire}

DIRECTION ARTISTIQUE
- Ambiance : {ambiance_choisie}
- Couleurs : {couleurs}
- Sites de référence appréciés : {urls_reference}
- Logo disponible : {oui_non}

CONTRAINTES
- Site bilingue FR/EN si {bilingue} = oui
- Design responsive, optimisé mobile
- Ton et vocabulaire adaptés au secteur, à la ville et à l'objectif ci-dessus
```

> **Filet de secours :** si « services phares » est vide, Claude Code part d'un gabarit typique
> du secteur déclaré à l'étape 1 - la maquette reste personnalisée par défaut.
>
> Honnêteté : la maquette est réellement « conçue spécialement pour votre activité ».
> Ne jamais mentir sur le temps passé - laisser la qualité parler.

---

## 11. Bilingue FR/EN

Chaque titre, sous-titre, label, chip, carte de style et message d'erreur des sections
précédentes doit exister en **deux versions**. Un **sélecteur de langue discret en haut de
l'accueil** suffit ; le choix se **propage à tout le parcours**. La langue choisie par le prospect
est **enregistrée dans le dashboard** (elle indique aussi dans quelle langue le recontacter et
produire la maquette).

---

## 12. Dashboard admin

Hors formulaire. C'est là qu'atterrit chaque soumission - la **« mine d'or »** pour les relances
J+14 / J+30. Sans lui, on perd la matière de réactivation.

### 12.1 Données enregistrées par lead

| Champ | Source |
|---|---|
| Prénom / Nom | Étape 6 |
| Numéro WhatsApp | Étape 6 |
| Email | Étape 6 |
| Meilleur moment pour joindre | Étape 6 |
| Secteur d'activité (+ précision si « Autre ») | Étape 1 |
| Ville (+ précision si « Autre ») | Étape 1 |
| Description activité | Étape 1 |
| **Objectif principal** | Étape 2 |
| Options cochées | Étape 2 |
| Nombre de pages | Étape 2 |
| **Montant d'ancrage (fourchette)** | Calculé |
| Type de site (vitrine / complet) | Calculé |
| Services phares / différenciation / action | Étape 3 |
| Style choisi / couleurs / références / logo | Étape 4 |
| Avancement contenu | Étape 5 |
| Budget déclaré | Étape 5 |
| Échéance | Étape 5 |
| Langue du lead (FR / EN) | Auto |
| **Dernière étape atteinte** | Auto |
| Date de soumission | Auto |
| Statut | Manuel : **incomplet** / nouveau / maquette envoyée / relancé / signé / mort |
| Dernière relance | Manuel |

### 12.2 Sauvegarde progressive (capture précoce des leads)

Chaque clic sur **« Continuer »** écrit l'**état partiel** du lead dans le dashboard, avec le
statut **« incomplet »** et la **dernière étape atteinte**. On capture ainsi les abandons en cours
de route - un prospect qui s'arrête à l'étape 3 reste relançable (secteur + objectif + options
+ ancrage déjà connus), au lieu d'être perdu faute d'avoir atteint l'étape 6.

- L'enregistrement se fait en arrière-plan, **sans rien changer à l'expérience visible**.
- Dès que l'étape 6 est validée, le statut passe de « incomplet » à « nouveau ».
- Les leads « incomplet » avec un numéro déjà saisi (rare avant l'étape 6) ou un email partiel
  sont priorisés ; les autres restent exploitables par secteur/objectif pour des campagnes.

### 12.3 Suivi du tunnel (taux de passage par étape)

Le dashboard agrège le **nombre de prospects atteignant chaque étape** (arrivées en 1, en 2,
en 3… jusqu'au résultat). Ce simple comptage révèle **où le formulaire fuit** : l'étape dont le
taux de passage chute est celle à corriger en priorité.

- Indicateur clé par étape : `arrivées à l'étape N ÷ arrivées à l'étape N-1`.
- Gratuit à instrumenter (la dernière étape atteinte est déjà enregistrée par lead).
- C'est ce qui rend toutes les optimisations **pilotables par les données**, pas à l'intuition.

### 12.4 Actions par client (boutons d'export)

Pour chaque lead, la fiche client expose **deux boutons de téléchargement** :

- **📄 Télécharger le devis (PDF)** - génère le devis du client à partir de ses réponses :
  socle + options cochées + palier de pages, postes fixes détaillés puis postes proportionnels
  (bilingue traduit en ligne concrète, jamais en coefficient brut), fourchette totale, frais
  récurrents affichés à part, et mentions (« estimation indicative, devis final après échange »).
  C'est le document d'ancrage, prêt à envoyer ou à présenter.

- **🤖 Télécharger le prompt Claude Code (PDF)** - génère le prompt structuré (gabarit
  section 10) pré-rempli avec les réponses du client, prêt à coller dans Claude Code pour
  produire la maquette. Permet de garder une trace par client et de relancer la génération.

> Les deux exports sont **par client spécifique** : on sélectionne un lead, on télécharge soit
> son devis, soit son prompt. Le devis reste un document commercial (aucun prix réduit) ;
> le prompt reste un document interne de production.

---

## 13. Enchaînement avec le tunnel de vente (rappel)

Après soumission, le relais se fait en conversation :

1. **Maquette** envoyée sur WhatsApp avec rendez-vous daté.
2. **Présentation** : montrer la maquette → faire réagir → ancrer le prix standard → libérer le Pack Lancement avec **date précise**.
3. **Relances** programmées (J+1, J+3, J+5, J+6, J+7) jusqu'à décision.
4. **Réactivation** des leads silencieux (J+14, J+30, événementiel).

> Le « pas trop cher » vit dans le Pack Lancement, **pas** dans le devis du formulaire.
> Cette séparation réconcilie l'accessibilité avec la puissance de l'ancrage.

---

## 14. Récapitulatif des règles à ne jamais enfreindre

- ✅ L'estimation du formulaire = prix **standard** (ancrage), jamais le prix réduit.
- ✅ Coordonnées (WhatsApp) collectées **avant** l'affichage du résultat.
- ✅ Toujours une **fourchette resserrée** (rapport ≈ 1,5), **haut mis en avant** ; jamais un chiffre sec.
- ✅ Socle = **2–3 pages incluses** ; pas de case « présentation » (zéro double comptage). Seuls les paliers 4–6 et 7+ ajoutent.
- ✅ Additionner options + paliers de pages **puis** appliquer les coefficients.
- ✅ Frais récurrents affichés **à part**.
- ✅ Privilégier le **tap** (chips, cartes, cases) ; éviter la saisie et le scroll. Champ « Autre » conditionnel uniquement.
- ✅ « Services phares » **fortement incité** ; sinon **filet de secours** = gabarit sectoriel.
- ✅ **Sauvegarde progressive** à chaque « Continuer » (statut « incomplet ») pour capter les abandons.
- ✅ **Suivi du taux de passage par étape** pour voir où ça fuit.
- ✅ Promesse de maquette avec **date de retour précise**.
- ✅ Chaque lead **tracé** dans le dashboard, avec exports devis PDF + prompt PDF.
- ✅ Tout le parcours **bilingue FR/EN**, langue enregistrée.
- ❌ Ne jamais afficher de remise / Pack Lancement dans le formulaire ou le devis exporté.
- ❌ Ne jamais montrer le coefficient brut au client.
- ❌ Ne jamais alourdir les 6 étapes (promesse : 2 minutes).
