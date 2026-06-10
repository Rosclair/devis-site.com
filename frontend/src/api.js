// Appels vers le backend PHP.
// En dev, Vite proxie /api → http://localhost/devis_sites/api (cf. vite.config.js).
// En production, les chemins sont résolus directement par Apache.

const API_BASE = '/api';

async function post(endpoint, data) {
  const res = await fetch(`${API_BASE}/${endpoint}`, {
    method:  'POST',
    headers: { 'Content-Type': 'application/json' },
    body:    JSON.stringify(data),
  });

  const json = await res.json().catch(() => ({}));

  if (!res.ok) {
    const msg = json.error || `Erreur HTTP ${res.status}`;
    throw new Error(msg);
  }

  return json;
}

// Sauvegarde progressive à chaque "Continuer" (étapes 1–5) - §12.2
export function saveLead(data) {
  return post('lead-save.php', data);
}

// Finalisation étape 6 : passage incomplet → nouveau, calcul ancrage - §12.2
export function finalizeLead(data) {
  return post('lead-finalize.php', data);
}
