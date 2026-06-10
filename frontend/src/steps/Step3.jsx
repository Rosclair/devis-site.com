import { useState } from 'react';
import NavButtons from '../components/NavButtons';

// §5.3 - Services phares fortement incités (sans bloquer) ; gabarit sectoriel en fallback.
export default function Step3({ t, data, saving, onContinue, onBack }) {
  const s = t.step3;

  const [services, setServices] = useState(data.services_phares   || '');
  const [diff,     setDiff]     = useState(data.differenciation    || '');
  const [action,   setAction]   = useState(data.action_prioritaire || '');
  const [erreur,   setErreur]   = useState(false);

  function handleContinue() {
    if (!action) { setErreur(true); return; }
    onContinue({
      services_phares:    services.trim(),
      differenciation:    diff.trim(),
      action_prioritaire: action,
    });
  }

  return (
    <div className="step-screen">
      <h1 className="step-title">{s.titre}</h1>
      <p className="step-subtitle">{s.sous_titre}</p>

      {/* Services phares - fortement incité, jamais bloquant */}
      <div className="field">
        <label className="field__label">{s.label_services}</label>
        <textarea
          className="field__input"
          value={services}
          onChange={e => setServices(e.target.value)}
          placeholder={s.placeholder_services}
          rows={3}
        />
        <span className="field__hint">{s.hint_services}</span>
      </div>

      {/* Différenciation - optionnel */}
      <div className="field">
        <div className="field__label-row">
          <label className="field__label">{s.label_diff}</label>
          <span className="field__badge">{s.badge_diff}</span>
        </div>
        <textarea
          className="field__input"
          value={diff}
          onChange={e => setDiff(e.target.value)}
          placeholder={s.placeholder_diff}
          rows={2}
        />
      </div>

      {/* Action prioritaire - chips - obligatoire */}
      <div className={`step-section${erreur && !action ? ' step-section--error' : ''}`}>
        <p className="step-section__label">{s.label_action} *</p>
        <div className="chip-grid">
          {s.actions.map(a => (
            <button
              key={a.cle}
              type="button"
              className={`chip${action === a.cle ? ' chip--active' : ''}`}
              onClick={() => { setAction(action === a.cle ? '' : a.cle); setErreur(false); }}
            >
              {a.label}
            </button>
          ))}
        </div>
        {erreur && !action && (
          <p className="step-section__error-msg">{t.erreur_requis}</p>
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
