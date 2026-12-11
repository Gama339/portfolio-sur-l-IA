<header>
    <div class="logo"><?= htmlspecialchars($aiPageName, ENT_QUOTES, 'UTF-8') ?></div>
    <nav<?php if (!empty($aiNavigationLabel)): ?> aria-label="<?= htmlspecialchars($aiNavigationLabel, ENT_QUOTES, 'UTF-8') ?>"<?php endif; ?>>
        <a href="#presentation">Présentation</a>
        <a href="#fonctionnalites">Fonctionnalités</a>
        <a href="#apropos">À propos</a>
        <a href="index.php">Accueil</a>
        <a href="velle_technologique.php">Veille technologique</a>
    </nav>
</header>