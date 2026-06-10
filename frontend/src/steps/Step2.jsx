import { useState } from 'react';
import { MapPin, Briefcase, Phone, ShoppingCart, Calendar, Globe, Building2, Check } from 'lucide-react';
import NavButtons from '../components/NavButtons';
import { estimer, classifierSite, formatFCFA } from '../tarifs';
import { useCountUp } from '../hooks/useCountUp';

const OBJECTIF_ICONS = {
  google:    MapPin,
  confiance: Briefcase,
  contacts:  Phone,
  vente:     ShoppingCart,
  rdv:       Calendar,
  export:    Globe,
  image:     Building2,
};

export default function Step2({ t, data, saving, onContinue, onBack }) {
  const s = t.step2;

  const [objectif, setObjectif] = useState(data.objectif_principal || '');
  const [options,  setOptions]  = useState(data.options            || []);
  const [palier,   setPalier]   = useState(data.palier_pages       || '2-3');
  const [erreur,   setErreur]   = useState(false);

  const isComplet  = classifierSite(options) === 'complet';
  const estimation = estimer(options, palier);

  // Count-up rapide (400ms) - feedback immédiat à chaque sélection
  const animMin = useCountUp(estimation.min, 400);
  const animMax = useCountUp(estimation.max, 400);

  function toggleOption(cle) {
    setOptions(prev =>
      prev.includes(cle) ? prev.filter(c => c !== cle) : [...prev, cle]
    );
  }

  function handleContinue() {
    if (!objectif) { setErreur(true); return; }
    onContinue({
      objectif_principal: objectif,
      options,
      palier_pages: palier,
      ancrage_min:  estimation.min,
      ancrage_max:  estimation.max,
      type_site:    classifierSite(options),
    });
  }

  return (
    <div className="step-screen">
      <h1 className="step-title">{s.titre}</h1>
      <p className="step-subtitle">{s.sous_titre}</p>

      {/* Objectif principal - chips, choix unique, obligatoire */}
      <section className={`s2-section${erreur && !objectif ? ' s2-section--error' : ''}`}>
        <p className="s2-section__label">{s.label_objectif} *</p>
        <p className="s2-section__sublabel">{s.sublabel_objectif}</p>
        <div className="chip-grid">
          {s.objectifs.map(obj => {
            const Icon = OBJECTIF_ICONS[obj.cle];
            return (
              <button
                key={obj.cle}
                type="button"
                className={`chip${objectif === obj.cle ? ' chip--active' : ''}`}
                onClick={() => { setObjectif(objectif === obj.cle ? '' : obj.cle); setErreur(false); }}
              >
                {Icon && <Icon size={14} aria-hidden="true" />}
                {obj.label}
              </button>
            );
          })}
        </div>
        {erreur && !objectif && (
          <p className="s2-section__error-msg">{t.erreur_requis}</p>
        )}
      </section>

      {/* Options additives - cases à cocher stylisées */}
      <section className="s2-section">
        <p className="s2-section__label">{s.label_options}</p>
        <div className="check-list">
          {s.options.map(opt => (
            <label
              key={opt.cle}
              className={`check-item${options.includes(opt.cle) ? ' check-item--active' : ''}`}
            >
              <input
                type="checkbox"
                className="check-item__input"
                checked={options.includes(opt.cle)}
                onChange={() => toggleOption(opt.cle)}
              />
              <span className="check-item__box" aria-hidden="true"><Check size={13} /></span>
              <span className="check-item__label">{opt.label}</span>
            </label>
          ))}
        </div>
      </section>

      {/* Palier pages - masqué pour les sites complets (pages incluses sans supplément) */}
      <section className="s2-section">
        <p className="s2-section__label">{s.label_pages}</p>
        {isComplet ? (
          <div className="pages-incluses-notice">
            <Check size={13} aria-hidden="true" />
            {s.pages_incluses_notice}
          </div>
        ) : (
          <>
            <p className="s2-section__sublabel">{s.sublabel_pages}</p>
            <div className="chip-row">
              {s.paliers.map(p => (
                <button
                  key={p.cle}
                  type="button"
                  className={`chip chip--equal${palier === p.cle ? ' chip--active' : ''}`}
                  onClick={() => setPalier(p.cle)}
                >
                  {p.label}
                </button>
              ))}
            </div>
          </>
        )}
      </section>

      {/* Toujours inclus - bande grisée, non cliquable, ✓ ambre */}
      <section className="s2-section">
        <p className="s2-section__label">{s.label_inclus}</p>
        <div className="inclus-band">
          {s.inclus.map(item => (
            <span key={item} className="inclus-item">
              <Check size={12} aria-hidden="true" />
              {item}
            </span>
          ))}
        </div>
      </section>

      {/* Footer sticky : estimation en direct + navigation */}
      <div className="step2-sticky-footer">
        <div className="est-block">
          <span className="est-block__label">{s.label_estimation}</span>
          <div className="est-block__range">
            <span className="est-block__min">{formatFCFA(animMin)}</span>
            <span className="est-block__sep">–</span>
            <span className="est-block__max">{formatFCFA(animMax)}</span>
          </div>
          <span className="est-block__mention">{s.mention_estimation}</span>
        </div>

        <NavButtons
          t={t}
          saving={saving}
          showBack={true}
          onBack={onBack}
          onContinue={handleContinue}
        />
      </div>
    </div>
  );
}
