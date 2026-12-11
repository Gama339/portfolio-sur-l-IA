<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Claude - Anthropic</title>

    <link rel="stylesheet" href="CSS/claude.css">
    <!-- Thème de coloration syntaxique uniquement -->
    <link rel="stylesheet" href="bibliotheques/highlight/styles/github-dark.min.css">
</head>

<body>

    <!-- Barre de navigation -->
<?php
$aiPageName = 'Claude';
$aiFooterText = 'Page informative consacrée à Claude et Anthropic.';
require __DIR__ . '/includes/ai-header.php';
?>

    <main>

        <!-- Présentation principale -->
        <section class="hero" id="presentation">

            <h1>Découvrez Claude</h1>

            <p>
                Explorez l'intelligence artificielle développée
                par Anthropic, conçue pour aider à réfléchir,
                rédiger, programmer et analyser des informations.
            </p>

            <a href="#fonctionnalites" class="btn">
                Découvrir Claude
            </a>

        </section>

        <!-- Fonctionnalités -->
        <section class="container" id="fonctionnalites">

            <h2>Les fonctionnalités de Claude</h2>

            <div class="cards">

                <article class="card">

                    <h3>Rédaction</h3>

                    <p>
                        Rédiger des textes, reformuler des documents,
                        résumer des informations et structurer des idées.
                    </p>

                </article>

                <article class="card">

                    <h3>Programmation</h3>

                    <p>
                        Générer du code, expliquer des algorithmes,
                        analyser des projets et aider à corriger des erreurs.
                    </p>

                </article>

                <article class="card">

                    <h3>Analyse de documents</h3>

                    <p>
                        Selon le modèle et les fonctionnalités disponibles,
                        examiner des documents, interpréter des contenus
                        et synthétiser des informations.
                    </p>

                </article>

            </div>

        </section>

        <!-- Présentation d'Anthropic -->
        <section class="container" id="apropos">

            <h2>À propos d'Anthropic</h2>

            <p>
                Anthropic est une entreprise spécialisée dans
                le développement de systèmes d'intelligence artificielle.
                Claude est sa famille de modèles d'IA conversationnelle.
            </p>

        </section>

    </main>

    <!-- Pied de page -->
<?php
require __DIR__ . '/includes/ai-footer.php';
?>
    <!-- Bibliothèque de coloration syntaxique -->
    <script src="bibliotheques/highlight/highlight.min.js"></script>

    <!-- Activation de la coloration syntaxique -->
    <script>
        hljs.highlightAll();
    </script>
</body>

</html>