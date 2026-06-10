// Sélecteur FR/EN discret en haut de l'accueil, propagé à tout le parcours (§11).
// La langue choisie est enregistrée dans le dashboard avec chaque lead.
export default function LanguageSwitcher({ langue, setLangue }) {
  return (
    <div className="lang-switcher" aria-label="Langue / Language">
      <button
        className={`lang-switcher__btn${langue === 'fr' ? ' active' : ''}`}
        onClick={() => setLangue('fr')}
        aria-pressed={langue === 'fr'}
      >
        FR
      </button>
      <span className="lang-switcher__sep" aria-hidden="true">/</span>
      <button
        className={`lang-switcher__btn${langue === 'en' ? ' active' : ''}`}
        onClick={() => setLangue('en')}
        aria-pressed={langue === 'en'}
      >
        EN
      </button>
    </div>
  );
}
