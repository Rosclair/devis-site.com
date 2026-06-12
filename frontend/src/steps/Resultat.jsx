import { CheckCircle2 } from 'lucide-react';
import { estimer, classifierSite, TARIFS } from '../tarifs';
import { useCountUp } from '../hooks/useCountUp';

function fmt(n) {
  return new Intl.NumberFormat('fr-FR').format(n);
}

// §5.7 - Résultat (hors étapes) : l'ancrage, jamais de prix réduit.
// Le haut de fourchette est l'ancre - accentué visuellement (§6.4).
export default function Resultat({ t, data, langue }) {
  const r = t.resultat;

  const coches  = data.options ?? [];
  const palier  = data.palier_pages ?? '2-3';
  const ancrage = (data.ancrage_min && data.ancrage_max)
    ? { min: data.ancrage_min, max: data.ancrage_max }
    : estimer(coches, palier);

  const typeSite  = data.type_site ?? classifierSite(coches);
  const typeLabel = typeSite === 'complet' ? r.type_complet : r.type_vitrine;

  // Min et max s'assemblent à des vitesses légèrement différentes - le max arrive en dernier, plus dramatique
  const animMin = useCountUp(ancrage.min, 850);
  const animMax = useCountUp(ancrage.max, 1150);

  // Date de retour - "avant [jour précis]" (§5.7), locale correcte selon la langue
  const locale = langue === 'en' ? 'en-GB' : 'fr-FR';
  const deadline = new Date();
  deadline.setDate(deadline.getDate() + 2);
  const deadlineStr = deadline.toLocaleDateString(locale, {
    weekday: 'long', day: 'numeric', month: 'long',
  });

  // Récap des options cochées - en excluant les coefficients (bilingue etc.)
  const optionLabels = coches
    .filter(c => TARIFS.options[c])
    .map(c => t.step2.options?.find(o => o.cle === c)?.label ?? TARIFS.options[c].label);

  // Palier pages - libellé complet (§5.7 "nombre de pages")
  const palierObj = t.step2.paliers?.find(p => p.cle === palier);
  const palierLabel = palierObj
    ? (palier === '1' ? palierObj.label : `${palierObj.label} ${r.pages_suffix}`)
    : '';

  const baseInclus = t.step2.inclus ?? [];

  return (
    <main className="resultat-screen">
      <h1 className="resultat-title">{r.titre}</h1>

      {/* Carte fourchette - haut mis en avant (§6.4) */}
      <div className="resultat-fourchette" aria-live="polite" aria-atomic="true">
        <span className="resultat-fourchette__label">{r.label_fourchette}</span>
        <div className="resultat-fourchette__range">
          <span className="resultat-fourchette__min">{fmt(animMin)}</span>
          <span className="resultat-fourchette__sep">–</span>
          <span>
            <span className="resultat-fourchette__max">{fmt(animMax)}</span>
            {' '}
            <span className="resultat-fourchette__currency">{r.devise}</span>
          </span>
        </div>
        <span className="resultat-fourchette__mention">{r.mention}</span>
        <span className="resultat-fourchette__type">{typeLabel}</span>
      </div>

      {/* Récap options + nombre de pages + éléments de base - §5.7 */}
      <div className="resultat-recap">
        <p className="resultat-recap__titre">{r.recap_titre}</p>
        <ul className="resultat-recap__list">
          {palierLabel && typeSite !== 'complet' && (
            <li className="resultat-recap__item resultat-recap__item--pages">
              {palierLabel}
            </li>
          )}
          {optionLabels.map(label => (
            <li key={label} className="resultat-recap__item">
              {label}
            </li>
          ))}
          {baseInclus.map(item => (
            <li key={item} className="resultat-recap__item resultat-recap__item--base">
              {item}
            </li>
          ))}
        </ul>
      </div>

      {/* Confirmation lead enregistré */}
      <p className="resultat-confirmation"><CheckCircle2 size={16} aria-hidden="true" /> {r.confirmation}</p>

      {/* Promesse datée - crée le rendez-vous de retour du tunnel (§5.7) */}
      <p className="resultat-promesse">
        {r.promesse_avant}{' '}
        <strong>{deadlineStr}</strong>.
      </p>

      {/* Frais récurrents affichés à part - ne gonflent pas la fourchette (§6.4) */}
      <div className="resultat-frais">
        <strong>{r.frais_titre}</strong>
        {r.frais_detail}
      </div>
    </main>
  );
}
