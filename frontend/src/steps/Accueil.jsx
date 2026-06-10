import { Gift } from 'lucide-react';

// §5.0 - Écran d'accueil (hors étapes, hors barre de progression)
// Rôle : réciprocité, ancrage de la promesse, déclenchement du tunnel.
export default function Accueil({ t, onStart }) {
  const a = t.accueil;
  return (
    <main className="accueil-screen">
      <h1 className="accueil-title">{a.titre}</h1>
      <p className="accueil-subtitle">{a.sous_titre}</p>

      <div className="accueil-bonus" role="note">
        <Gift size={28} aria-hidden="true" />
        {a.bonus}
      </div>

      <div className="accueil-badges" aria-label={a.badges_aria}>
        {a.badges.map(b => (
          <span key={b} className="accueil-badge">{b}</span>
        ))}
      </div>

      <div className="accueil-cta">
        <button className="btn-continue" onClick={onStart} type="button">
          {a.cta}
        </button>
      </div>

      {/* 2–3 mini-preuves - signaux de confiance chiffrés */}
      <div className="accueil-preuves">
        <p className="accueil-preuves__label">{a.preuves_label}</p>
        <div className="accueil-preuves__logos">
          {a.preuves_items.map(p => (
            <div key={p.valeur} className="accueil-preuve-item">
              <span className="accueil-preuve-item__valeur">{p.valeur}</span>
              <span className="accueil-preuve-item__label">{p.label}</span>
            </div>
          ))}
        </div>
      </div>
    </main>
  );
}
