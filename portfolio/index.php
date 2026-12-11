<?php
$pageTitle = 'Accueil | Portfolio Dorian JACQUES - BTS SIO SISR';
include __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="container hero-grid">
        <div class="hero-content">
            <div class="status-badge">
                <span class="dot"></span> <?= htmlspecialchars($profil['statut']) ?>
            </div>
            <h1><?= htmlspecialchars($profil['nom']) ?></h1>
            <p class="subtitle">
                Étudiant en <strong>BTS SIO option SISR</strong> à <?= htmlspecialchars($profil['ecole']) ?> — Titulaire d'un Bac Pro CIEL (Mention Très Bien).
            </p>
            <p class="hero-desc">
                Passionné par l'administration des systèmes, les infrastructures réseaux et la maintenance matérielle, je recherche une alternance au rythme de <strong><?= htmlspecialchars($profil['rythme']) ?></strong> pour mettre mes compétences au service d'une équipe IT.
            </p>
            <div class="hero-cta">
                <a href="experiences.php" class="btn btn-primary">Mes expériences</a>
                <a href="profil.php#cv-section" class="btn btn-outline">Consulter mon CV</a>
                <a href="<?= htmlspecialchars($profil['linkedin']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-social btn-linkedin">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M19 3A2 2 0 0 1 21 5V19A2 2 0 0 1 19 21H5A2 2 0 0 1 3 19V5A2 2 0 0 1 5 3H19M18.5 18.5V13.2A3.26 3.26 0 0 0 15.24 9.94C14.39 9.94 13.4 10.46 12.92 11.24V10.13H10.13V18.5H12.92V13.57C12.92 12.8 13.54 12.17 14.31 12.17A1.4 1.4 0 0 1 15.71 13.57V18.5H18.5M6.88 8.56A1.68 1.68 0 0 0 8.56 6.88C8.56 5.95 7.81 5.19 6.88 5.19A1.69 1.69 0 0 0 5.19 6.88C5.19 7.81 5.95 8.56 6.88 8.56M8.27 18.5V10.13H5.5V18.5H8.27Z"/></svg>
                    LinkedIn
                </a>
                <a href="<?= htmlspecialchars($profil['github']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-social btn-github">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M12 2A10 10 0 0 0 2 12c0 4.42 2.87 8.17 6.84 9.5.5.08.66-.23.66-.5v-1.69c-2.77.6-3.36-1.34-3.36-1.34-.46-1.16-1.11-1.47-1.11-1.47-.91-.62.07-.6.07-.6 1 .07 1.53 1.03 1.53 1.03.87 1.52 2.34 1.07 2.91.83.09-.65.35-1.09.63-1.34-2.22-.25-4.55-1.11-4.55-4.92 0-1.11.38-2 1.03-2.71-.1-.25-.45-1.29.1-2.64 0 0 .84-.27 2.75 1.02.79-.22 1.65-.33 2.5-.33.85 0 1.71.11 2.5.33 1.91-1.29 2.75-1.02 2.75-1.02.55 1.35.2 2.39.1 2.64.65.71 1.03 1.6 1.03 2.71 0 3.82-2.34 4.66-4.57 4.91.36.31.69.92.69 1.85V21c0 .27.16.59.67.5C19.14 20.16 22 16.42 22 12A10 10 0 0 0 12 2Z"/></svg>
                    GitHub
                </a>
            </div>
            <div class="hero-meta">
                <span>📍 <?= htmlspecialchars($profil['ville']) ?> & <?= htmlspecialchars($profil['mobilite']) ?></span>
                <span>📅 Rythme : <?= htmlspecialchars($profil['rythme']) ?></span>
            </div>
        </div>

        <div class="hero-card">
            <div class="terminal-header">
                <span class="t-dot red"></span>
                <span class="t-dot yellow"></span>
                <span class="t-dot green"></span>
                <span class="t-title">dorian@sisr-iris:~</span>
            </div>
            <div class="terminal-body">
                <p><span class="cmd">$ whoami</span><br>Dorian JACQUES — Technicien Support & Systèmes</p>
                <p><span class="cmd">$ formation --current</span><br>BTS SIO SISR (2026-2028) @ MediaSchool IRIS Paris 17e</p>
                <p><span class="cmd">$ rythme --alternance</span><br>3 jours en entreprise / 2 jours à l'école</p>
                <p><span class="cmd">$ diploma --previous</span><br>Bac Pro CIEL — Mention Très Bien (2023-2026)</p>
                <p><span class="cmd">$ skills --top</span><br>Active Directory • GLPI (N1-N3) • Réseau IP • Hardware</p>
                <p><span class="cmd">$ status</span><br><span class="text-success">Disponible immédiatement pour contrat d'alternance</span></p>
            </div>
        </div>
    </div>
</section>

<section class="section bg-alt">
    <div class="container">
        <div class="section-header">
            <h2>Explorer mon Portfolio</h2>
            <p>Accédez directement aux différentes rubriques de mon parcours.</p>
        </div>

        <div class="skills-grid">
            <a href="profil.php" class="card nav-card">
                <span class="tag">01 • Présentation</span>
                <h3>Profil, Parcours & CV</h3>
                <p>Mon parcours scolaire, mes centres d'intérêt ainsi que la prévisualisation et le téléchargement de mon CV PDF.</p>
                <span class="card-arrow">Ouvrir la page →</span>
            </a>

            <a href="ecole.php" class="card nav-card">
                <span class="tag">02 • Établissement</span>
                <h3>Mon École (IRIS Paris 17e)</h3>
                <p>Présentation de MediaSchool IRIS, du programme BTS SIO option SISR, du rythme 3j/2j et carte interactive.</p>
                <span class="card-arrow">Ouvrir la page →</span>
            </a>

            <a href="experiences.php" class="card nav-card">
                <span class="tag">03 • Terrain</span>
                <h3>Expériences & Missions</h3>
                <p>Mes stages chez Vulcain Engineering Group et CARAC : GLPI, Active Directory, migration de domaines et réseau.</p>
                <span class="card-arrow">Ouvrir la page →</span>
            </a>

            <a href="competences.php" class="card nav-card">
                <span class="tag">04 • Savoir-faire</span>
                <h3>Compétences SISR</h3>
                <p>Administration systèmes, déploiement réseau, maintenance hardware et qualités professionnelles.</p>
                <span class="card-arrow">Ouvrir la page →</span>
            </a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>