import { useState } from 'react';
import { Moon, Cloud, Palette, Leaf, Ruler, Smile, Sparkles, MessageCircle } from 'lucide-react';
import NavButtons from '../components/NavButtons';

const AMBIANCE_ICONS = {
  elegant:     Moon,
  minimaliste: Cloud,
  colore:      Palette,
  naturel:     Leaf,
  corporate:   Ruler,
  accessible:  Smile,
  luxe:        Sparkles,
  discuter:    MessageCircle,
};

// Aperçus CSS pour chaque ambiance - gradients définis localement (§5.4)
const AMBIANCE_STYLES = {
  elegant:     { background: 'linear-gradient(135deg, #1a1a2e, #16213e, #0f3460)' },
  minimaliste: { background: 'linear-gradient(135deg, #f8f9fa, #e9ecef)' },
  colore:      { background: 'linear-gradient(135deg, #f093fb, #f5576c, #4facfe)' },
  naturel:     { background: 'linear-gradient(135deg, #e8d5b7, #a0845c, #5a7a4c)' },
  corporate:   { background: 'linear-gradient(135deg, #1e3a5f, #2d5282, #4a6fa5)' },
  accessible:  { background: 'linear-gradient(135deg, #a8edea, #fecdd3)' },
  luxe:        { background: 'linear-gradient(135deg, #1a1a1a, #2d2d2d, #c9a84c)' },
  discuter:    { background: 'linear-gradient(135deg, #e2e8f0, #f8fafc)' },
};

// §5.4 - Seul écran où un léger scroll vertical est accepté.
export default function Step4({ t, data, saving, onContinue, onBack }) {
  const s = t.step4;

  const [style,    setStyle]    = useState(data.style_choisi    || '');
  const [couleurs, setCouleurs] = useState(data.couleurs        || '');
  const [refs,     setRefs]     = useState(data.urls_reference  || '');
  const [erreur,   setErreur]   = useState(false);

  return (
    <div className="step-screen">
      <h1 className="step-title">{s.titre}</h1>
      <p className="step-subtitle">{s.sous_titre}</p>

      {/* 8 cartes d'ambiance - obligatoire */}
      <div className={`step-section${erreur && !style ? ' step-section--error' : ''}`}>
        <p className="step-section__label">{s.label_ambiance} *</p>
        <div className="ambiance-grid">
          {s.ambiances.map(a => {
            const Icon = AMBIANCE_ICONS[a.cle];
            return (
              <button
                key={a.cle}
                type="button"
                className={`ambiance-card${style === a.cle ? ' ambiance-card--active' : ''}`}
                onClick={() => { setStyle(style === a.cle ? '' : a.cle); setErreur(false); }}
              >
                <div className="ambiance-card__preview" style={AMBIANCE_STYLES[a.cle]} />
                <div className="ambiance-card__info">
                  <span className="ambiance-card__label">
                    {Icon && <Icon size={14} aria-hidden="true" />}
                    {a.label}
                  </span>
                  <span className="ambiance-card__desc">{a.desc}</span>
                </div>
              </button>
            );
          })}
        </div>
        {erreur && !style && (
          <p className="step-section__error-msg">{t.erreur_requis}</p>
        )}
      </div>

      {/* Couleurs - optionnel */}
      <div className="field">
        <div className="field__label-row">
          <label className="field__label">{s.label_couleurs}</label>
          <span className="field__badge">{s.badge_couleurs}</span>
        </div>
        <input
          type="text"
          className="field__input"
          value={couleurs}
          onChange={e => setCouleurs(e.target.value)}
          placeholder={s.placeholder_couleurs}
        />
      </div>

      {/* URLs de référence - optionnel */}
      <div className="field">
        <div className="field__label-row">
          <label className="field__label">{s.label_refs}</label>
          <span className="field__badge">{s.badge_refs}</span>
        </div>
        <input
          type="text"
          inputMode="url"
          autoCapitalize="none"
          className="field__input"
          value={refs}
          onChange={e => setRefs(e.target.value)}
          placeholder={s.placeholder_refs}
        />
      </div>

      <NavButtons
        t={t}
        saving={saving}
        showBack={true}
        onBack={onBack}
        onContinue={() => {
          if (!style) { setErreur(true); return; }
          onContinue({
            style_choisi:   style,
            couleurs:       couleurs.trim(),
            urls_reference: refs.trim(),
          });
        }}
      />
    </div>
  );
}
