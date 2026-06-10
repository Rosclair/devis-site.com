// Boutons de navigation partagés par tous les steps.
// Label dynamique : "Continuer" (1-5) ou "Voir mon estimation" (step 6) - §5.8.
export default function NavButtons({ onContinue, onBack, showBack = true, isFinal = false, saving = false, t }) {
  const label = saving
    ? t.chargement
    : isFinal
      ? t.voir_estimation
      : t.continuer;

  return (
    <div className={`nav-buttons${showBack ? '' : ' nav-buttons--no-back'}`}>
      {showBack && (
        <button className="btn-back" onClick={onBack} disabled={saving} type="button">
          {t.precedent}
        </button>
      )}
      <button
        className="btn-continue"
        onClick={onContinue}
        disabled={saving}
        type="button"
      >
        {label}
      </button>
    </div>
  );
}
