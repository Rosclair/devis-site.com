import { useState } from 'react';
import NavButtons from '../components/NavButtons';

// §5.5 - 100 % chips, zéro saisie clavier, zéro scroll.
export default function Step5({ t, data, saving, onContinue, onBack }) {
  const s = t.step5;

  const [contenu,  setContenu]  = useState(data.avancement_contenu || '');
  const [budget,   setBudget]   = useState(data.budget             || '');
  const [echeance, setEcheance] = useState(data.echeance           || '');
  const [erreur,   setErreur]   = useState(false);

  function handleContinue() {
    if (!budget) { setErreur(true); return; }
    onContinue({ avancement_contenu: contenu, budget, echeance });
  }

  return (
    <div className="step-screen">
      <h1 className="step-title">{s.titre}</h1>
      <p className="step-subtitle">{s.sous_titre}</p>

      {/* Contenu disponible */}
      <div className="step-section">
        <p className="step-section__label">{s.label_contenu}</p>
        <div className="chip-grid">
          {s.contenu_chips.map(c => (
            <button
              key={c.cle}
              type="button"
              className={`chip${contenu === c.cle ? ' chip--active' : ''}`}
              onClick={() => setContenu(contenu === c.cle ? '' : c.cle)}
            >
              {c.label}
            </button>
          ))}
        </div>
      </div>

      {/* Budget - obligatoire */}
      <div className={`step-section${erreur && !budget ? ' step-section--error' : ''}`}>
        <p className="step-section__label">{s.label_budget} *</p>
        <div className="chip-grid">
          {s.budget_chips.map(c => (
            <button
              key={c.cle}
              type="button"
              className={`chip${budget === c.cle ? ' chip--active' : ''}`}
              onClick={() => { setBudget(budget === c.cle ? '' : c.cle); setErreur(false); }}
            >
              {c.label}
            </button>
          ))}
        </div>
        {erreur && !budget && (
          <p className="step-section__error-msg">{t.erreur_requis}</p>
        )}
      </div>

      {/* Échéance */}
      <div className="step-section">
        <p className="step-section__label">{s.label_echeance}</p>
        <div className="chip-grid">
          {s.echeance_chips.map(c => (
            <button
              key={c.cle}
              type="button"
              className={`chip${echeance === c.cle ? ' chip--active' : ''}`}
              onClick={() => setEcheance(echeance === c.cle ? '' : c.cle)}
            >
              {c.label}
            </button>
          ))}
        </div>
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
