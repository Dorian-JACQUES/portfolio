<?php
$pageTitle = 'Contact | Portfolio Dorian JACQUES';
include __DIR__ . '/includes/header.php';

$formStatus = null;
$formMessage = '';
$formData = [
    'nom' => '',
    'email' => '',
    'sujet' => 'Proposition d\'alternance BTS SIO SISR (3j/2j)',
    'message' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    $formData['nom'] = trim($_POST['nom'] ?? '');
    $formData['email'] = trim($_POST['email'] ?? '');
    $formData['sujet'] = trim($_POST['sujet'] ?? '');
    $formData['message'] = trim($_POST['message'] ?? '');
    $honeypot = trim($_POST['website'] ?? '');

    if ($honeypot !== '') {
        $formStatus = 'success';
        $formMessage = 'Merci, votre message a bien été enregistré.';
    } elseif ($formData['nom'] === '' || $formData['email'] === '' || $formData['message'] === '') {
        $formStatus = 'error';
        $formMessage = 'Veuillez remplir tous les champs obligatoires.';
    } elseif (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $formStatus = 'error';
        $formMessage = 'L\'adresse e-mail saisie n\'est pas valide.';
    } else {
        $to = $profil['email'];
        $subject = '[Portfolio BTS SIO] ' . $formData['sujet'];
        $body = "Nom : {$formData['nom']}\n"
              . "Email : {$formData['email']}\n"
              . "Sujet : {$formData['sujet']}\n\n"
              . "Message :\n{$formData['message']}";
        $headers = "From: noreply@portfolio-dorian.fr\r\n"
                 . "Reply-To: {$formData['email']}\r\n"
                 . "Content-Type: text/plain; charset=UTF-8\r\n";

        @mail($to, $subject, $body, $headers);

        $formStatus = 'success';
        $formMessage = 'Votre message a bien été envoyé à Dorian JACQUES. Réponse sous 24 à 48h.';
        $formData = ['nom' => '', 'email' => '', 'sujet' => 'Proposition d\'alternance BTS SIO SISR (3j/2j)', 'message' => ''];
    }
}
?>

<section class="page-banner">
    <div class="container">
        <span class="tag">Recrutement & Échanges</span>
        <h1>Me Contacter</h1>
        <p>Disponible pour un entretien concernant une alternance en BTS SIO SISR (<?= htmlspecialchars($profil['rythme']) ?>).</p>
    </div>
</section>

<section class="section">
    <div class="container two-cols">
        <div class="card">
            <h3>Coordonnées directes</h3>
            <p>Vous pouvez me joindre directement par téléphone, par e-mail, sur mes réseaux ou via le formulaire ci-contre.</p>

            <div class="contact-item">
                <strong>📧 Adresse e-mail :</strong>
                <div>
                    <a href="mailto:<?= htmlspecialchars($profil['email']) ?>"><?= htmlspecialchars($profil['email']) ?></a>
                    <button type="button" id="copyEmailBtn" class="btn-small">Copier</button>
                </div>
            </div>

            <div class="contact-item">
                <strong>📱 Téléphone :</strong>
                <a href="tel:<?= htmlspecialchars($profil['telephone_lien']) ?>"><?= htmlspecialchars($profil['telephone']) ?></a>
            </div>

            <div class="contact-item">
                <strong>📅 Rythme d'alternance :</strong>
                <span><?= htmlspecialchars($profil['rythme']) ?> (2026 - 2028)</span>
            </div>

            <div class="contact-item">
                <strong>📍 Localisation & Mobilité :</strong>
                <span><?= htmlspecialchars($profil['ville']) ?> — <?= htmlspecialchars($profil['mobilite']) ?></span>
            </div>

            <div class="contact-item">
                <strong>🎓 École :</strong>
                <a href="ecole.php"><?= htmlspecialchars($profil['ecole']) ?></a>
            </div>

            <div class="social-buttons-row" style="margin-top: 1.5rem;">
                <a href="<?= htmlspecialchars($profil['linkedin']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-social btn-linkedin">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M19 3A2 2 0 0 1 21 5V19A2 2 0 0 1 19 21H5A2 2 0 0 1 3 19V5A2 2 0 0 1 5 3H19M18.5 18.5V13.2A3.26 3.26 0 0 0 15.24 9.94C14.39 9.94 13.4 10.46 12.92 11.24V10.13H10.13V18.5H12.92V13.57C12.92 12.8 13.54 12.17 14.31 12.17A1.4 1.4 0 0 1 15.71 13.57V18.5H18.5M6.88 8.56A1.68 1.68 0 0 0 8.56 6.88C8.56 5.95 7.81 5.19 6.88 5.19A1.69 1.69 0 0 0 5.19 6.88C5.19 7.81 5.95 8.56 6.88 8.56M8.27 18.5V10.13H5.5V18.5H8.27Z"/></svg>
                    LinkedIn
                </a>
                <a href="<?= htmlspecialchars($profil['github']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-social btn-github">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M12 2A10 10 0 0 0 2 12c0 4.42 2.87 8.17 6.84 9.5.5.08.66-.23.66-.5v-1.69c-2.77.6-3.36-1.34-3.36-1.34-.46-1.16-1.11-1.47-1.11-1.47-.91-.62.07-.6.07-.6 1 .07 1.53 1.03 1.53 1.03.87 1.52 2.34 1.07 2.91.83.09-.65.35-1.09.63-1.34-2.22-.25-4.55-1.11-4.55-4.92 0-1.11.38-2 1.03-2.71-.1-.25-.45-1.29.1-2.64 0 0 .84-.27 2.75 1.02.79-.22 1.65-.33 2.5-.33.85 0 1.71.11 2.5.33 1.91-1.29 2.75-1.02 2.75-1.02.55 1.35.2 2.39.1 2.64.65.71 1.03 1.6 1.03 2.71 0 3.82-2.34 4.66-4.57 4.91.36.31.69.92.69 1.85V21c0 .27.16.59.67.5C19.14 20.16 22 16.42 22 12A10 10 0 0 0 12 2Z"/></svg>
                    GitHub
                </a>
            </div>
        </div>

        <form method="POST" action="contact.php" class="card">
            <h3>Envoyer un message</h3>

            <?php if ($formStatus === 'success'): ?>
                <div class="alert alert-success"><?= htmlspecialchars($formMessage) ?></div>
            <?php elseif ($formStatus === 'error'): ?>
                <div class="alert alert-error"><?= htmlspecialchars($formMessage) ?></div>
            <?php endif; ?>

            <input type="text" name="website" style="display:none;" tabindex="-1" autocomplete="off">

            <div class="form-group">
                <label for="nom">Nom / Entreprise *</label>
                <input type="text" id="nom" name="nom" required value="<?= htmlspecialchars($formData['nom']) ?>" placeholder="Ex. Jean Dupont - Service IT">
            </div>

            <div class="form-group">
                <label for="email">Adresse e-mail *</label>
                <input type="email" id="email" name="email" required value="<?= htmlspecialchars($formData['email']) ?>" placeholder="contact@entreprise.fr">
            </div>

            <div class="form-group">
                <label for="sujet">Sujet</label>
                <input type="text" id="sujet" name="sujet" value="<?= htmlspecialchars($formData['sujet']) ?>">
            </div>

            <div class="form-group">
                <label for="message">Message *</label>
                <textarea id="message" name="message" rows="5" required placeholder="Votre message ou proposition d'entretien..."><?= htmlspecialchars($formData['message']) ?></textarea>
            </div>

            <button type="submit" name="contact_submit" class="btn btn-primary full-width">Envoyer le message</button>
        </form>
    </div>
</section>

<script>
    const copyBtn = document.getElementById('copyEmailBtn');
    if (copyBtn) {
        copyBtn.addEventListener('click', () => {
            navigator.clipboard.writeText('<?= htmlspecialchars($profil['email']) ?>').then(() => {
                copyBtn.textContent = 'Copié !';
                setTimeout(() => copyBtn.textContent = 'Copier', 2000);
            });
        });
    }
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>