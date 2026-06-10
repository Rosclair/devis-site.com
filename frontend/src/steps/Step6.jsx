import { useState } from 'react';
import { Check, Lock } from 'lucide-react';
import NavButtons from '../components/NavButtons';

function hasEnoughDigits(val) {
  return val.replace(/\D/g, '').length >= 8;
}

function looksLikeEmail(val) {
  return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(val.trim());
}

// §5.6 - Capture du lead avant l'affichage du résultat. Consentement bloquant.
export default function Step6({ t, data, saving, onContinue, onBack }) {
  const s = t.step6;

  const [nom,          setNom]          = useState(data.prenom_nom      || '');
  const [whatsapp,     setWhatsapp]     = useState(data.whatsapp         || '');
  const [email,        setEmail]        = useState(data.email            || '');
  const [moment,       setMoment]       = useState(data.meilleur_moment  || '');
  const [consentement, setConsentement] = useState(data.consentement     || false);
  const [errors,       setErrors]       = useState({});

  function clearError(key) {
    setErrors(prev => { const e = { ...prev }; delete e[key]; return e; });
  }

  function validate() {
    const e = {};
    if (!nom.trim())                      e.nom          = t.erreurs.champ_requis;
    if (!whatsapp.trim())                 e.whatsapp     = t.erreurs.champ_requis;
    else if (!hasEnoughDigits(whatsapp))  e.whatsapp     = t.erreurs.whatsapp_invalide;
    if (!email.trim())                    e.email        = t.erreurs.champ_requis;
    else if (!looksLikeEmail(email))      e.email        = t.erreurs.email_invalide;
    if (!consentement)                    e.consentement = t.erreurs.consentement;
    return e;
  }

  function handleContinue() {
    const e = validate();
    if (Object.keys(e).length) { setErrors(e); return; }
    onContinue({
      prenom_nom:      nom.trim(),
      whatsapp:        whatsapp.trim(),
      email:           email.trim(),
      meilleur_moment: moment,
      consentement,
    });
  }

  return (
    <div className="step-screen">
      <h1 className="step-title">{s.titre}</h1>
      <p className="step-subtitle">{s.sous_titre}</p>

      <div className="fields">

        {/* Prénom / Nom */}
        <div className="field">
          <label className="field__label">{s.label_nom}</label>
          <input
            type="text"
            className={`field__input${errors.nom ? ' field__input--error' : ''}`}
            value={nom}
            onChange={e => { setNom(e.target.value); clearError('nom'); }}
            placeholder={s.placeholder_nom}
            autoComplete="name"
          />
          {errors.nom && <span className="field__error">{errors.nom}</span>}
        </div>

        {/* WhatsApp - friction max, mention 🔒 directement dessous */}
        <div className="field">
          <label className="field__label">{s.label_whatsapp}</label>
          <input
            type="tel"
            inputMode="tel"
            className={`field__input${errors.whatsapp ? ' field__input--error' : ''}`}
            value={whatsapp}
            onChange={e => { setWhatsapp(e.target.value); clearError('whatsapp'); }}
            placeholder={s.placeholder_wa}
            autoComplete="tel"
          />
          <span className="wa-lock"><Lock size={12} aria-hidden="true" /> {s.confidentialite}</span>
          {errors.whatsapp && <span className="field__error">{errors.whatsapp}</span>}
        </div>

        {/* Email */}
        <div className="field">
          <label className="field__label">{s.label_email}</label>
          <input
            type="email"
            inputMode="email"
            autoCapitalize="none"
            className={`field__input${errors.email ? ' field__input--error' : ''}`}
            value={email}
            onChange={e => { setEmail(e.target.value); clearError('email'); }}
            placeholder={s.placeholder_email}
            autoComplete="email"
          />
          {errors.email && <span className="field__error">{errors.email}</span>}
        </div>

      </div>

      {/* Meilleur moment - chips, optionnel */}
      <div className="step-section">
        <div className="field__label-row">
          <p className="step-section__label">{s.label_moment}</p>
          <span className="field__badge">{s.badge_moment}</span>
        </div>
        <div className="chip-row">
          {s.moment_chips.map(c => (
            <button
              key={c.cle}
              type="button"
              className={`chip chip--equal${moment === c.cle ? ' chip--active' : ''}`}
              onClick={() => setMoment(moment === c.cle ? '' : c.cle)}
            >
              {c.label}
            </button>
          ))}
        </div>
      </div>

      {/* Consentement - obligatoire, bloquant */}
      <label className={`consent-label${errors.consentement ? ' consent-label--error' : ''}`}>
        <input
          type="checkbox"
          className="consent-input"
          checked={consentement}
          onChange={e => { setConsentement(e.target.checked); clearError('consentement'); }}
        />
        <span className={`consent-box${consentement ? ' consent-box--checked' : ''}`} aria-hidden="true"><Check size={13} /></span>
        <span className="consent-text">{s.label_consentement}</span>
      </label>
      {errors.consentement && (
        <span className="field__error consent-error">{errors.consentement}</span>
      )}

      <NavButtons
        t={t}
        saving={saving}
        showBack={true}
        isFinal={true}
        onBack={onBack}
        onContinue={handleContinue}
      />
    </div>
  );
}
