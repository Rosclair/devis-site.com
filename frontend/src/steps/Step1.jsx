import { useState } from 'react';
import NavButtons from '../components/NavButtons';

export default function Step1({ t, data, saving, onContinue, onBack }) {
  const s = t.step1;

  const [nom,           setNom]           = useState(data.nom_entreprise  || '');
  const [secteur,       setSecteur]       = useState(data.secteur         || '');
  const [secteurPrecise,setSecteurPrecise]= useState(data.secteur_precise || '');
  const [description,   setDescription]  = useState(data.description     || '');
  const [ville,         setVille]        = useState(data.ville            || '');
  const [villePrecise,  setVillePrecise] = useState(data.ville_precise    || '');
  const [errors,        setErrors]       = useState({});

  // Détection "Autre" par position : toujours le dernier élément de la liste
  const autresSecteur = s.secteurs[s.secteurs.length - 1];
  const autresVille   = s.villes[s.villes.length - 1];
  const isAutreSecteur = secteur === autresSecteur;
  const isAutreVille   = ville   === autresVille;

  function clearError(key) {
    setErrors(prev => { const e = { ...prev }; delete e[key]; return e; });
  }

  function validate() {
    const e = {};
    if (!nom.trim())                              e.nom = t.erreurs.champ_requis;
    if (!secteur)                                 e.secteur = t.erreurs.champ_requis;
    if (isAutreSecteur && !secteurPrecise.trim()) e.secteur_precise = t.erreurs.champ_requis;
    if (!description.trim())                      e.description = t.erreurs.champ_requis;
    if (!ville)                                   e.ville = t.erreurs.champ_requis;
    if (isAutreVille && !villePrecise.trim())     e.ville_precise = t.erreurs.champ_requis;
    return e;
  }

  function handleContinue() {
    const e = validate();
    if (Object.keys(e).length) { setErrors(e); return; }
    onContinue({
      nom_entreprise:  nom.trim(),
      secteur,
      secteur_precise: isAutreSecteur ? secteurPrecise.trim() : '',
      description:     description.trim(),
      ville,
      ville_precise:   isAutreVille ? villePrecise.trim() : '',
    });
  }

  return (
    <div className="step-screen">
      <h1 className="step-title">{s.titre}</h1>
      <p className="step-subtitle">{s.sous_titre}</p>

      <div className="fields">

        {/* Nom de l'entreprise */}
        <div className="field">
          <label className="field__label">{s.label_nom}</label>
          <input
            className={`field__input${errors.nom ? ' field__input--error' : ''}`}
            type="text"
            value={nom}
            onChange={e => { setNom(e.target.value); clearError('nom'); }}
            placeholder={s.placeholder_nom}
            autoComplete="organization"
          />
          {errors.nom && <span className="field__error">{errors.nom}</span>}
        </div>

        {/* Secteur d'activité */}
        <div className="field">
          <label className="field__label">{s.label_secteur}</label>
          <div className="field__select-wrap">
            <select
              className={`field__select${errors.secteur ? ' field__input--error' : ''}`}
              value={secteur}
              onChange={e => { setSecteur(e.target.value); clearError('secteur'); }}
            >
              <option value="" disabled>-</option>
              {s.secteurs.map(sec => (
                <option key={sec} value={sec}>{sec}</option>
              ))}
            </select>
          </div>
          {errors.secteur && <span className="field__error">{errors.secteur}</span>}
        </div>

        {/* Précision secteur - conditionnel */}
        {isAutreSecteur && (
          <div className="field field--conditional">
            <label className="field__label">{s.label_secteur_autre}</label>
            <input
              className={`field__input${errors.secteur_precise ? ' field__input--error' : ''}`}
              type="text"
              value={secteurPrecise}
              onChange={e => { setSecteurPrecise(e.target.value); clearError('secteur_precise'); }}
              autoFocus
            />
            {errors.secteur_precise && <span className="field__error">{errors.secteur_precise}</span>}
          </div>
        )}

        {/* Phrase d'activité */}
        <div className="field">
          <label className="field__label">{s.label_description}</label>
          <input
            className={`field__input${errors.description ? ' field__input--error' : ''}`}
            type="text"
            value={description}
            onChange={e => { setDescription(e.target.value); clearError('description'); }}
            placeholder={s.placeholder_desc}
          />
          {errors.description && <span className="field__error">{errors.description}</span>}
        </div>

        {/* Ville */}
        <div className="field">
          <label className="field__label">{s.label_ville}</label>
          <div className="field__select-wrap">
            <select
              className={`field__select${errors.ville ? ' field__input--error' : ''}`}
              value={ville}
              onChange={e => { setVille(e.target.value); clearError('ville'); }}
            >
              <option value="" disabled>-</option>
              {s.villes.map(v => (
                <option key={v} value={v}>{v}</option>
              ))}
            </select>
          </div>
          {errors.ville && <span className="field__error">{errors.ville}</span>}
        </div>

        {/* Précision ville - conditionnel */}
        {isAutreVille && (
          <div className="field field--conditional">
            <label className="field__label">{s.label_ville_autre}</label>
            <input
              className={`field__input${errors.ville_precise ? ' field__input--error' : ''}`}
              type="text"
              value={villePrecise}
              onChange={e => { setVillePrecise(e.target.value); clearError('ville_precise'); }}
              autoFocus
            />
            {errors.ville_precise && <span className="field__error">{errors.ville_precise}</span>}
          </div>
        )}

      </div>

      <NavButtons
        t={t}
        saving={saving}
        showBack={true}
        onBack={onBack}
        onContinue={handleContinue}
      />
    </div>
  );
}
