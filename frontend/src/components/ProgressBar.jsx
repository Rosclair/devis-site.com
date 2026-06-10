// Barre de progression visible uniquement sur les steps 1-6 (§4, §3).
// "Étape X sur 6" - honnête et animée en douceur.
export default function ProgressBar({ current, total, t }) {
  const pct = Math.round((current / total) * 100);
  return (
    <div className="progress-wrapper" role="progressbar" aria-valuenow={current} aria-valuemax={total}>
      <div className="progress-label">
        {t.etape} {current} {t.sur} {total}
      </div>
      <div className="progress-track">
        <div className="progress-fill" style={{ width: `${pct}%` }} />
      </div>
    </div>
  );
}
