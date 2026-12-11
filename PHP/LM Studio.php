<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f4ff">
    <title>LM Studio — Exécuter des modèles localement</title>
    <link rel="stylesheet" href="CSS/lm-studio.css">
</head>

<body>
    <header>
        <div class="logo">LM Studio</div>
        <nav aria-label="Navigation principale">
            <a href="#presentation">Présentation</a>
            <a href="#fonctionnalites">Fonctionnalités</a>
            <a href="#apropos">À propos</a>
            <a href="index.php">Accueil</a>
            <a href="velle_technologique.php">Veille technologique</a>
        </nav>
    </header>

    <main>
        <section class="hero" id="presentation">
            <p class="eyebrow">IA locale</p>
            <h1>Découvrez LM Studio</h1>
            <p>
                Une application de bureau pour découvrir et exécuter des modèles de langage sur son ordinateur,
                puis les utiliser dans une interface de conversation ou depuis une application.
            </p>
            <a href="#fonctionnalites" class="btn">Découvrir ses fonctionnalités</a>
        </section>

        <section class="container" id="fonctionnalites">
            <h2>Ses fonctionnalités</h2>
            <div class="cards">
                <article class="card">
                    <h3>Conversation avec des modèles</h3>
                    <p>
                        Rechercher, télécharger et lancer des modèles compatibles, puis échanger avec eux dans
                        l’interface de discussion de LM Studio.
                    </p>
                </article>

                <article class="card">
                    <h3>Analyse de documents</h3>
                    <p>
                        Ajouter des documents à une conversation pour poser des questions sur leur contenu. Avec un
                        modèle téléchargé, ce traitement peut rester local à l’ordinateur.
                    </p>
                </article>

                <article class="card">
                    <h3>API locale</h3>
                    <p>
                        Démarrer un serveur local pour connecter un modèle à des scripts ou applications, notamment
                        au moyen de points d’accès compatibles avec l’API OpenAI.
                    </p>
                </article>
            </div>
        </section>

        <section class="container about" id="apropos">
            <h2>À propos de LM Studio</h2>
            <p>
                LM Studio est un logiciel de bureau : ce n’est pas un modèle de langage unique. Il sert à gérer et
                exécuter différents modèles compatibles sur son propre matériel. Après le téléchargement d’un modèle,
                les conversations et le serveur local peuvent fonctionner sans connexion Internet.
            </p>
            <p class="sources">
                Documentation officielle :
                <a href="https://lmstudio.ai/docs/app/basics" target="_blank" rel="noopener noreferrer">prise en
                    main</a>,
                <a href="https://lmstudio.ai/docs/developer/core/server" target="_blank"
                    rel="noopener noreferrer">serveur local et API</a>,
                <a href="https://lmstudio.ai/docs/app/offline" target="_blank" rel="noopener noreferrer">utilisation
                    hors ligne</a>.
            </p>
        </section>
    </main>

    <footer>
        <p>Page de présentation de LM Studio.</p>
    </footer>
</body>

</html>