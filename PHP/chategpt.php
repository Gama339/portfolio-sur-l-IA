<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>OpenAI - ChatGPT</title>

    <link rel="stylesheet" href="CSS/chategpt.css">
    <!-- Thème de coloration syntaxique uniquement -->
    <link rel="stylesheet" href="bibliotheques/highlight/styles/github-dark.min.css">
</head>

<body>

    <!-- Barre de navigation -->
    <header>

        <div class="logo">
            OpenAI
        </div>

        <nav>
            <a href="#presentation">Présentation</a>
            <a href="#fonctionnalites">Fonctionnalités</a>
            <a href="#apropos">À propos</a>
            <a href="index.php">Accueil</a>
            <a href="velle_technologique.php">Veille technologique</a>

        </nav>

    </header>

    <!-- Présentation principale -->
    <main>

        <section class="hero" id="presentation">

            <h1>Découvrez ChatGPT</h1>

            <p>
                Explorez l'intelligence artificielle développée
                par OpenAI pour dialoguer, apprendre, créer
                et résoudre des problèmes.
            </p>

            <a href="#fonctionnalites" class="btn">
                Découvrir ChatGPT
            </a>

        </section>

        <!-- Fonctionnalités -->
        <section class="container" id="fonctionnalites">

            <h2>Les fonctionnalités de ChatGPT</h2>

            <div class="cards">

                <article class="card">

                    <h3>Rédaction</h3>

                    <p>
                        Rédiger des textes, résumer des documents,
                        expliquer des concepts et trouver des idées.
                    </p>

                </article>

                <article class="card">

                    <h3>Programmation</h3>

                    <p>
                        Écrire du code, expliquer des algorithmes,
                        corriger des erreurs et concevoir des projets.
                    </p>
                    <div class="code-example">
                        <pre><code>
        &lt;h1&gt;Bonjour le monde !&lt;/h1&gt;
        &lt;p&gt;Ceci est un exemple de codes html.&lt;/p&gt;
        </code></pre>
                    </div>

                </article>

                <article class="card">

                    <h3>Analyse multimodale</h3>

                    <p>
                        Selon le modèle et les fonctionnalités disponibles,
                        analyser des images, travailler avec la voix
                        et traiter différents types de contenus.
                    </p>

                </article>

            </div>

        </section>

        <!-- Présentation d'OpenAI -->
        <section class="container" id="apropos">

            <h2>À propos d'OpenAI</h2>

            <p>
                OpenAI est une entreprise spécialisée dans
                la recherche et le développement de systèmes
                d'intelligence artificielle. ChatGPT est l'un
                de ses assistants conversationnels.
            </p>

        </section>

    </main>

    <!-- Pied de page -->
    <footer>

        <p>
            Page informative consacrée à OpenAI et ChatGPT.
        </p>

    </footer>
    <!-- Bibliothèque de coloration syntaxique -->
    <script src="bibliotheques/highlight/highlight.min.js"></script>

    <!-- Activation de la coloration syntaxique -->
    <script>
        hljs.highlightAll();
    </script>
</body>

</html>