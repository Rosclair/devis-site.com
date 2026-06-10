import { useState, useEffect, useCallback } from 'react';
import fr from './i18n/fr';
import en from './i18n/en';
import { saveLead, finalizeLead } from './api';
import ProgressBar from './components/ProgressBar';
import LanguageSwitcher from './components/LanguageSwitcher';
import Accueil from './steps/Accueil';
import Step1 from './steps/Step1';
import Step2 from './steps/Step2';
import Step3 from './steps/Step3';
import Step4 from './steps/Step4';
import Step5 from './steps/Step5';
import Step6 from './steps/Step6';
import Resultat from './steps/Resultat';

// État initial du formulaire - tous les champs des §5.1 à §5.6
const INITIAL_DATA = {
  nom_entreprise: '', secteur: '', secteur_precise: '',
  ville: '', ville_precise: '', description: '',
  objectif_principal: '', options: [], palier_pages: '2-3',
  services_phares: '', differenciation: '', action_prioritaire: '',
  style_choisi: '', couleurs: '', urls_reference: '', logo: '',
  avancement_contenu: '', budget: '', echeance: '',
  prenom_nom: '', whatsapp: '', email: '',
  meilleur_moment: '', consentement: false,
  ancrage_min: null, ancrage_max: null, type_site: null,
};

// ─── Persistance mobile (survie au verrouillage écran) ──────────────────────
// localStorage > sessionStorage : survit quand iOS/Android tue l'onglet en arrière-plan.
const DRAFT_KEY = 'devis_draft';
const UUID_KEY  = 'devis_session_uuid';
const DRAFT_TTL = 24 * 60 * 60 * 1000; // 24 h

function readDraft() {
  try {
    const raw = localStorage.getItem(DRAFT_KEY);
    if (!raw) return null;
    const d = JSON.parse(raw);
    if (Date.now() - (d.savedAt ?? 0) > DRAFT_TTL) {
      localStorage.removeItem(DRAFT_KEY);
      localStorage.removeItem(UUID_KEY);
      return null;
    }
    return d;
  } catch { return null; }
}

function writeDraft(step, formData, langue) {
  try {
    localStorage.setItem(DRAFT_KEY, JSON.stringify({ step, formData, langue, savedAt: Date.now() }));
  } catch {}
}

function clearDraft() {
  localStorage.removeItem(DRAFT_KEY);
  localStorage.removeItem(UUID_KEY);
}
// ────────────────────────────────────────────────────────────────────────────

// UUID stable - localStorage pour survivre au kill de l'onglet (§12.2)
function generateUUID() {
  if (typeof crypto !== 'undefined' && typeof crypto.randomUUID === 'function') {
    return crypto.randomUUID();
  }
  return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, c => {
    const r = Math.random() * 16 | 0;
    return (c === 'x' ? r : (r & 0x3 | 0x8)).toString(16);
  });
}

function getSessionUuid() {
  let id = localStorage.getItem(UUID_KEY);
  if (!id) {
    id = generateUUID();
    localStorage.setItem(UUID_KEY, id);
  }
  return id;
}

export default function App() {
  const [step,     setStep]     = useState(() => readDraft()?.step     ?? 0);
  const [visible,  setVisible]  = useState(true); // animation slide
  const [langue,   setLangue]   = useState(() => readDraft()?.langue   ?? 'fr');
  const [formData, setFormData] = useState(() => ({ ...INITIAL_DATA, ...(readDraft()?.formData ?? {}) }));
  const [saving,   setSaving]   = useState(false);
  const [sessionUuid]           = useState(getSessionUuid);

  const t = langue === 'fr' ? fr : en;

  // Persistance automatique à chaque changement d'état
  useEffect(() => {
    if (step === 7) {
      clearDraft(); // Formulaire terminé : on efface pour une prochaine visite propre
    } else {
      writeDraft(step, formData, langue);
    }
  }, [step, formData, langue]);

  // Transition slide + fade entre écrans (§3)
  const navigate = useCallback((nextStep) => {
    setVisible(false);
    setTimeout(() => {
      setStep(nextStep);
      window.scrollTo({ top: 0, behavior: 'instant' });
      setVisible(true);
    }, 200);
  }, []);

  // Sauvegarde progressive : étapes 1–5 → statut "incomplet" (§12.2)
  const handleContinue = useCallback(async (stepData = {}) => {
    setFormData(prev => ({ ...prev, ...stepData }));

    setSaving(true);
    try {
      await saveLead({
        session_uuid: sessionUuid,
        ...stepData,
        derniere_etape_atteinte: step,
        langue,
      });
    } catch (e) {
      // Silencieux : ne jamais bloquer l'UX pour une sauvegarde (§12.2)
      console.warn('[devis] sauvegarde progressive:', e.message);
    } finally {
      setSaving(false);
    }

    navigate(step + 1);
  }, [step, sessionUuid, langue, navigate]);

  // Finalisation étape 6 → statut "incomplet" → "nouveau" (§12.2)
  const handleFinalize = useCallback(async (step6Data = {}) => {
    setFormData(prev => ({ ...prev, ...step6Data }));

    setSaving(true);
    try {
      const result = await finalizeLead({
        session_uuid: sessionUuid,
        ...step6Data,
        langue,
      });
      // Le serveur est la source de vérité pour l'ancrage (tarifs.php §6)
      if (result?.ok) {
        setFormData(prev => ({
          ...prev,
          ancrage_min: result.ancrage_min,
          ancrage_max: result.ancrage_max,
          type_site:   result.type_site,
        }));
      }
    } catch (e) {
      console.warn('[devis] finalisation:', e.message);
      // Navigation quand même - les valeurs JS seront affichées en fallback
    } finally {
      setSaving(false);
    }

    navigate(7);
  }, [sessionUuid, langue, navigate]);

  const handleBack = useCallback(() => navigate(step - 1), [step, navigate]);

  const isStep = step >= 1 && step <= 6;

  const stepProps = { t, data: formData, saving, onBack: handleBack };

  return (
    <div className="app-container">
      <header className="app-header">
        <LanguageSwitcher langue={langue} setLangue={setLangue} />
      </header>

      {isStep && <ProgressBar current={step} total={6} t={t} />}

      <div className={`screen-wrapper${visible ? '' : ' is-hidden'}`}>
        {step === 0 && <Accueil t={t} onStart={() => navigate(1)} />}
        {step === 1 && <Step1 {...stepProps} onContinue={handleContinue} />}
        {step === 2 && <Step2 {...stepProps} onContinue={handleContinue} />}
        {step === 3 && <Step3 {...stepProps} onContinue={handleContinue} />}
        {step === 4 && <Step4 {...stepProps} onContinue={handleContinue} />}
        {step === 5 && <Step5 {...stepProps} onContinue={handleContinue} />}
        {step === 6 && <Step6 {...stepProps} onContinue={handleFinalize} />}
        {step === 7 && <Resultat t={t} data={formData} langue={langue} />}
      </div>
    </div>
  );
}
