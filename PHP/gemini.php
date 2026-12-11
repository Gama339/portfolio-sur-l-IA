<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Google Gemini</title>

    <link rel="stylesheet" href="CSS/gemini.css">
    <!-- Thème de coloration syntaxique uniquement -->
    <link rel="stylesheet" href="bibliotheques/highlight/styles/github-dark.min.css">
</head>

<body>

    <header>
        <div class="logo">Gemini</div>

        <nav>
            <a href="#presentation">Présentation</a>
            <a href="#fonctionnalites">Fonctionnalités</a>
            <a href="#apropos">À propos</a>
            <a href="index.php">Accueil</a>
            <a href="velle_technologique.php">Veille technologique</a>
        </nav>
    </header>

    <main>

        <section class="hero" id="presentation">
            <h1>Google Gemini</h1>

            <p>
                Découvrez l'intelligence artificielle développée
                par Google et ses nombreuses possibilités.
            </p>

            <a href="#fonctionnalites" class="btn">
                Découvrir Gemini
            </a>
        </section>

        <section class="container" id="fonctionnalites">
            <h2>Ses fonctionnalités</h2>

            <div class="cards">

                <article class="card">
                    <h3>Rédaction</h3>
                    <p>
                        Rédiger des textes, résumer des documents
                        et répondre à des questions.
                    </p>
                </article>

                <article class="card">
                    <h3>Programmation</h3>
                    <p>
                        Générer du code, expliquer des algorithmes
                        et aider à corriger des erreurs.
                    </p>
                </article>

                <article class="card">
                    <h3>Multimodalité</h3>
                    <p>
                        Analyser différents types de contenus,
                        notamment du texte et des images.
                    </p>
                </article>

            </div>
        </section>

        <section class="container" id="apropos">
            <h2>À propos de Gemini</h2>

            <p>
                Gemini est une famille de modèles d'intelligence
                artificielle développée par Google.
                Ses capacités dépendent du modèle utilisé.
            </p>
        </section>

    </main>

    <footer>
        <p>Page de présentation de Google Gemini.</p>
    </footer>
    <!-- Bibliothèque de coloration syntaxique -->
    <script src="bibliotheques/highlight/highlight.min.js"></script>

    <!-- Activation de la coloration syntaxique -->
    <script>
        hljs.highlightAll();
    </script>
</body>

</html>