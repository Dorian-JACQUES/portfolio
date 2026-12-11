<?php
$pageTitle = 'Profil & CV | Portfolio Dorian JACQUES';
include __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <span class="tag">Présentation</span>
        <h1>Profil, Parcours & Curriculum Vitae</h1>
        <p>Un parcours technique orienté systèmes, réseaux, cybersécurité et support utilisateurs.</p>
    </div>
</section>

<section class="section">
    <div class="container two-cols">
        <div class="card">
            <h3>Qui suis-je ?</h3>
            <p>
                Je m'appelle <strong>Dorian JACQUES</strong> et je suis étudiant en <strong>BTS SIO (Services Informatiques aux Organisations) option SISR</strong> à <strong>MediaSchool IRIS Paris 17e</strong>.
            </p>
            <p>
                Après avoir obtenu mon <strong>Bac Pro CIEL</strong> (Cybersécurité, Informatique et réseaux, ÉLectronique) avec la <strong>Mention Très Bien</strong>, je poursuis mes études en alternance sur un rythme de <strong><?= htmlspecialchars($profil['rythme']) ?></strong>.
            </p>
            <p>
                Mes expériences en entreprise chez <strong>Vulcain Engineering Group</strong> et <strong>CARAC</strong> m'ont appris à intervenir avec méthode, aussi bien sur le support utilisateurs (N1 à N3) que sur le déploiement réseau et la maintenance matérielle.
            </p>

            <div class="info-list">
                <div><strong>📅 Rythme d'alternance :</strong> <?= htmlspecialchars($profil['rythme']) ?></div>
                <div><strong>📍 Localisation :</strong> Chaumontel (95270) — Permis B</div>
                <div><strong>🗣️ Langues :</strong> Français (langue natale), Anglais (écrit & documentation technique)</div>
                <div><strong>🏆 Distinction :</strong> Aile d'Or Aéromodélisme</div>
            </div>

            <div class="social-buttons-row">
                <a href="<?= htmlspecialchars($profil['linkedin']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-social btn-linkedin">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M19 3A2 2 0 0 1 21 5V19A2 2 0 0 1 19 21H5A2 2 0 0 1 3 19V5A2 2 0 0 1 5 3H19M18.5 18.5V13.2A3.26 3.26 0 0 0 15.24 9.94C14.39 9.94 13.4 10.46 12.92 11.24V10.13H10.13V18.5H12.92V13.57C12.92 12.8 13.54 12.17 14.31 12.17A1.4 1.4 0 0 1 15.71 13.57V18.5H18.5M6.88 8.56A1.68 1.68 0 0 0 8.56 6.88C8.56 5.95 7.81 5.19 6.88 5.19A1.69 1.69 0 0 0 5.19 6.88C5.19 7.81 5.95 8.56 6.88 8.56M8.27 18.5V10.13H5.5V18.5H8.27Z"/></svg>
                    Voir mon LinkedIn
                </a>
                <a href="<?= htmlspecialchars($profil['github']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-social btn-github">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M12 2A10 10 0 0 0 2 12c0 4.42 2.87 8.17 6.84 9.5.5.08.66-.23.66-.5v-1.69c-2.77.6-3.36-1.34-3.36-1.34-.46-1.16-1.11-1.47-1.11-1.47-.91-.62.07-.6.07-.6 1 .07 1.53 1.03 1.53 1.03.87 1.52 2.34 1.07 2.91.83.09-.65.35-1.09.63-1.34-2.22-.25-4.55-1.11-4.55-4.92 0-1.11.38-2 1.03-2.71-.1-.25-.45-1.29.1-2.64 0 0 .84-.27 2.75 1.02.79-.22 1.65-.33 2.5-.33.85 0 1.71.11 2.5.33 1.91-1.29 2.75-1.02 2.75-1.02.55 1.35.2 2.39.1 2.64.65.71 1.03 1.6 1.03 2.71 0 3.82-2.34 4.66-4.57 4.91.36.31.69.92.69 1.85V21c0 .27.16.59.67.5C19.14 20.16 22 16.42 22 12A10 10 0 0 0 12 2Z"/></svg>
                    Voir mon GitHub
                </a>
            </div>
        </div>

        <div class="timeline">
            <div class="timeline-item">
                <span class="time-badge">2026 - 2028</span>
                <h4>BTS SIO — Option SISR (En alternance)</h4>
                <p class="place">MediaSchool IRIS, Paris 17e • Rythme : <?= htmlspecialchars($profil['rythme']) ?></p>
                <p>Solutions d'Infrastructure, Systèmes et Réseaux : administration Windows/Linux, virtualisation, réseaux TCP/IP, cybersécurité, supervision et gestion de parc.</p>
            </div>

            <div class="timeline-item">
                <span class="time-badge">2023 - 2026</span>
                <h4>Bac Pro CIEL — Mention Très Bien</h4>
                <p class="place">Lycée IRIS, Paris 17e</p>
                <p>Cybersécurité, Informatique et réseaux, ÉLectronique : mise en service de réseaux locaux, maintenance informatique, diagnostic matériel et sécurisation des postes.</p>
            </div>
        </div>
    </div>
</section>

<!-- Section Prévisualisation & Téléchargement du CV -->
<section id="cv-section" class="section bg-alt">
    <div class="container">
        <div class="cv-header-bar">
            <div>
                <h2>Mon Curriculum Vitae</h2>
                <p>Visualisez directement mon CV ci-dessous ou téléchargez-le au format PDF.</p>
            </div>
            <div class="cv-actions">
                <a href="<?= htmlspecialchars($profil['cv_path']) ?>" download="CV_Dorian_JACQUES_BTS_SIO_SISR.pdf" class="btn btn-primary">
                    ⬇ Télécharger le CV (PDF)
                </a>
                <a href="<?= htmlspecialchars($profil['cv_path']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline">
                    Ouvrir dans un nouvel onglet ↗
                </a>
            </div>
        </div>

        <div class="cv-preview-card">
            <embed src="<?= htmlspecialchars($profil['cv_path']) ?>" type="application/pdf" class="cv-viewer">
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Centres d'intérêt</h2>
            <p>Des activités techniques et collectives qui nourrissent ma curiosité et mon esprit d'équipe.</p>
        </div>

        <div class="skills-grid">
            <div class="card">
                <h3>🖥️ Montage PC & Hardware</h3>
                <p>Assemblage de configurations sur mesure, choix des composants, diagnostic matériel et optimisation des performances.</p>
            </div>
            <div class="card">
                <h3>✈️ Aéromodélisme (Aile d'Or)</h3>
                <p>Pratique de l'aéromodélisme exigeant précision, rigueur technique, réglages mécaniques/électroniques et maîtrise du pilotage.</p>
            </div>
            <div class="card">
                <h3>🔧 Bricolage & Mécanique</h3>
                <p>Goût prononcé pour la réparation, la compréhension du fonctionnement des systèmes et la résolution concrète de pannes.</p>
            </div>
            <div class="card">
                <h3>⚽ Sport collectif & Gaming</h3>
                <p>Esprit d'équipe, communication rapide sous pression, stratégie et suivi des nouvelles technologies.</p>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>