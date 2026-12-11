<?php
$pageTitle = 'Mon École — MediaSchool IRIS Paris 17e | Portfolio Dorian JACQUES';
include __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <span class="tag">Établissement de formation</span>
        <h1><?= htmlspecialchars($ecoleInfo['nom']) ?></h1>
        <p><?= htmlspecialchars($ecoleInfo['groupe']) ?></p>
    </div>
</section>

<section class="section">
    <div class="container two-cols">
        <div class="card">
            <h3>Présentation de l'école & Rythme</h3>
            <p>
                Située au cœur du <strong>17e arrondissement de Paris</strong>, l'école <strong>IRIS</strong> (membre du groupe <strong>MediaSchool</strong>) est un établissement d'enseignement supérieur privé spécialisé dans les métiers de l'informatique, des réseaux, du développement et de la cybersécurité.
            </p>
            <p>
                Après y avoir suivi mon cursus secondaire au <strong>Lycée IRIS</strong> (obtention du Bac Pro CIEL avec Mention Très Bien), j'y poursuis désormais mon <strong>BTS SIO option SISR en alternance</strong> (promotion 2026 - 2028) sur un rythme de <strong><?= htmlspecialchars($profil['rythme']) ?></strong>.
            </p>

            <div class="info-list">
                <div><strong>📅 Rythme d'alternance :</strong> <?= htmlspecialchars($profil['rythme']) ?></div>
                <div><strong>📍 Adresse du campus :</strong> <?= htmlspecialchars($ecoleInfo['adresse']) ?></div>
                <div><strong>📞 Standard accueil :</strong> <a href="tel:+33144018670"><?= htmlspecialchars($ecoleInfo['telephone']) ?></a></div>
                <div><strong>🌐 Site officiel :</strong> <a href="<?= htmlspecialchars($ecoleInfo['site_web']) ?>" target="_blank" rel="noopener noreferrer">ecoleiris.fr/campus/paris ↗</a></div>
            </div>

            <div style="margin-top: 1.25rem;">
                <h4>🚇 Accès & Transports :</h4>
                <ul class="clean-list" style="margin-top: 0.5rem;">
                    <?php foreach ($ecoleInfo['transports'] as $transport): ?>
                        <li><?= htmlspecialchars($transport) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <div class="card map-card">
            <div class="map-header">
                <h3>Localisation du Campus</h3>
                <a href="<?= htmlspecialchars($ecoleInfo['map_external_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn-small">
                    Ouvrir dans Google Maps ↗
                </a>
            </div>
            <div class="map-container">
                <iframe
                    src="<?= htmlspecialchars($ecoleInfo['map_embed_url']) ?>"
                    class="map-iframe"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="Carte de localisation MediaSchool IRIS Paris 17e">
                </iframe>
            </div>
        </div>
    </div>
</section>

<section class="section bg-alt">
    <div class="container">
        <div class="section-header">
            <h2>Le BTS SIO — Option SISR</h2>
            <p>Solutions d'Infrastructure, Systèmes et Réseaux (Bac +2 — Diplôme d'État).</p>
        </div>

        <div class="skills-grid">
            <div class="card">
                <h3>🖥️ Administration Systèmes</h3>
                <p>Installation, configuration et maintenance des serveurs Windows Server et Linux (Debian/Ubuntu), gestion d'annuaires Active Directory et stratégies de groupe (GPO).</p>
            </div>

            <div class="card">
                <h3>🌐 Architecture & Réseaux</h3>
                <p>Conception d'architectures réseau, adressage IP, routage, commutation (VLAN), mise en place de services réseau (DNS, DHCP, VPN) et supervision.</p>
            </div>

            <div class="card">
                <h3>🔒 Cybersécurité des Infrastructures</h3>
                <p>Protection des données et des accès, pare-feu, sécurisation des postes et serveurs, gestion des sauvegardes et plans de continuité d'activité.</p>
            </div>

            <div class="card">
                <h3>📋 Support & Gestion de Projet IT</h3>
                <p>Gestion des incidents et du parc informatique (ITIL / GLPI), rédaction de documentations techniques et réalisation de projets professionnels en alternance.</p>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>