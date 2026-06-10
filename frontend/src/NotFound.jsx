export default function NotFound() {
  return (
    <div style={{
      minHeight: '100dvh',
      display: 'flex',
      flexDirection: 'column',
      alignItems: 'center',
      justifyContent: 'center',
      fontFamily: 'Inter, system-ui, sans-serif',
      gap: '12px',
      color: '#6B7280',
    }}>
      <span style={{ fontSize: '3rem', fontWeight: 800, color: '#1A1A1A' }}>404</span>
      <p style={{ fontSize: '1rem' }}>Cette page n'existe pas.</p>
      <a href="/" style={{ fontSize: '0.875rem', color: '#1F6B45', textDecoration: 'none', fontWeight: 600 }}>
        ← Retour à l'accueil
      </a>
    </div>
  );
}
