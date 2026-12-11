<?php
$pageTitle = 'Expériences & Missions | Dorian JACQUES';
include __DIR__ . '/includes/header.php';
?>

<section class="page-banner">
    <div class="container">
        <span class="tag">Parcours professionnel</span>
        <h1>Expériences & Réalisations</h1>
        <p>Missions techniques réalisées lors de mes stages en entreprise.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <!-- Filtres par domaine -->
        <div class="filter-bar">
            <button class="filter-btn active" data-filter="all">Toutes les missions</button>
            <button class="filter-btn" data-filter="systeme">Systèmes & Support</button>
            <button class="filter-btn" data-filter="reseau">Réseau & Déploiement</button>
            <button class="filter-btn" data-filter="hardware">Hardware & Parc</button>
        </div>

        <div class="missions-list" id="missionsGrid">
            <?php foreach ($missions as $m): ?>
                <article class="card mission-full-card" data-category="<?= htmlspecialchars($m['categorie']) ?>">
                    <div class="card-top">
                        <span class="tag"><?= htmlspecialchars($m['badge']) ?></span>
                        <span class="period"><?= htmlspecialchars($m['periode']) ?></span>
                    </div>

                    <h2><?= htmlspecialchars($m['titre']) ?></h2>
                    <p class="company-name"><?= htmlspecialchars($m['entreprise']) ?> — <?= htmlspecialchars($m['poste']) ?></p>
                    <p><?= htmlspecialchars($m['contexte']) ?></p>

                    <h4>Réalisations concrètes :</h4>
                    <ul class="clean-list">
                        <?php foreach ($m['actions'] as $action): ?>
                            <li><?= htmlspecialchars($action) ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <div class="tech-tags">
                        <?php foreach ($m['outils'] as $outil): ?>
                            <span><?= htmlspecialchars($outil) ?></span>
                        <?php endforeach; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
    // Filtrage dynamique des expériences
    const filterBtns = document.querySelectorAll('.filter-btn');
    const missionCards = document.querySelectorAll('.mission-full-card');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const filter = btn.dataset.filter;

            missionCards.forEach(card => {
                card.style.display = (filter === 'all' || card.dataset.category === filter) ? 'block' : 'none';
            });
        });
    });
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>