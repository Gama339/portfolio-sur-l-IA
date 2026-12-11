<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Veille technologique - Intelligence artificielle</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="CSS/bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS personnel -->
    <!--<link rel="stylesheet" href="CSS/CSS_porte_folio.css"> -->
    <link rel="stylesheet" href="CSS/CSS_porte_folio.css">
    <link rel="icon" href="image/favicon.svg" />
    <link rel="script" href="JS/horloge.js">
    <link rel="stylesheet" href="CSS/horloge.css">



</head>

<body>

    <!-- ================= HEADER ================= -->
    <header class="container py-4">

        <div class="site-header">

            <h1 id="titreprinsipale">
                Veille technologique
            </h1>
            <div class="blackout-sidebar-time">

                <p id="blackout-horloge" class="blackout-sidebar-clock" aria-label="Heure_locale">
                    --:--:--
                </p>

            </div>
            <nav aria-label="Navigation principale">

                <a class="btn btn-primary me-2" href="index.php">
                    Accueil
                </a>

                <!-- <a class="btn btn-primary" href="velle_technologique.php">Veille technologique</a> -->

            </nav>

        </div>

    </header>


    <!-- ================= CONTENU PRINCIPAL ================= -->
    <main class="container my-4 text-center">

        <!-- Image principale -->
        <img src="image/IA2.webp" class="img-fluid mb-4"
            alt="Illustration de la veille technologique sur l'intelligence artificielle">
        <!-- Conteneur de l'image et de son halo lumineux -->
        <!-- <div class="image-glow"><img src="image/IA2.png" alt="Illustration futuriste" class="glow-target"></div> -->

        <!-- Chargement du générateur de halo -->
        <!-- <script src="JS/halo.js" defer></script> -->

        <!-- Table des matières -->
        <nav class="table-matiere mb-5" aria-labelledby="titre-table-matiere">
            <h2 id="titre-table-matiere">Table des matières</h2>
            <ol>
                <li><a href="#introduction">Introduction</a></li>
                <li><a href="#types-ia">Les différents types d'intelligences artificielles</a></li>
                <li><a href="#gemini">Google Gemini</a></li>
                <li><a href="#chatgpt">OpenAI — ChatGPT</a></li>
                <li><a href="#claude">Claude</a></li>
                <li><a href="#ollama">Ollama</a></li>
                <li><a href="#lm-studio">LM Studio</a></li>
            </ol>
        </nav>

        <!-- Introduction -->
        <section class="introduction mb-5" id="introduction" aria-labelledby="titre-introduction">
            <h2 id="titre-introduction">Les intelligences artificielles et le développement web</h2>
            <p>
                Cette veille technologique explore la place de l'intelligence artificielle dans le développement
                web et logiciel. Elle présente plusieurs assistants et outils, leurs usages pour concevoir ou
                améliorer des sites web, ainsi que leurs avantages et leurs limites. L'objectif est de comparer
                leurs capacités à partir d'exemples concrets.
            </p>
        </section>

        <section class="dif_type_ia" id="types-ia" aria-labelledby="titre-types-ia">
            <h3 id="titre-types-ia">Les différents types d'intelligences artificielles</h3>
            <div>
                <p>
                    Les intelligences artificielles peuvent être classées en deux grandes catégories : les LLM
                    (<em>Large Language Models</em>) et les World Models, ou modèles du monde. Les LLM traitent
                    et génèrent du langage, tandis que les World Models cherchent à représenter et à prédire
                    l'évolution d'un environnement.
                </p>
                <p class="source">
                    Source : <a href="https://fenxi.fr/blog/alternatives-llms-world-models/" target="_blank"
                        rel="noopener noreferrer">fenxi.fr</a>
                </p>
            </div>
        </section>


        <!-- ================= CARTE 1 : GEMINI ================= -->
        <article class="card mb-4 ai-card ai-gemini" id="gemini">

            <!-- Logo Gemini -->
            <div class="ai-image-container">

                <img src="image/Google-Gemini-Logo.png" class="img-fluid ai-logo" id="imgbl1"
                    alt="Logo de Google Gemini" loading="lazy">

            </div>

            <div class="card-body">

                <h2 class="card-title">Google Gemini</h2>

                <h3 class="card-subtitle mb-3">
                    L'intelligence artificielle de Google
                </h3>

                <!-- Description -->
                <p class="card-text text-justify">
                    Gemini est une famille de modèles d'intelligence
                    artificielle développée par Google. Elle peut aider
                    à la rédaction, à l'analyse de documents et à la
                    programmation.
                </p>

                <!-- Capacités web -->
                <h4>Capacités en développement web</h4>

                <p class="card-text text-justify">
                    Cette partie permettra d'étudier ses capacités à
                    produire du HTML et du CSS, à générer du JavaScript,
                    à expliquer du code et à participer à la création
                    d'interfaces web.
                </p>
                <!-- Prévisualisation de la page Gemini -->
                <div class="preview-container">

                    <h4 class="preview-title">Aperçu de la page Gemini</h4>

                    <iframe src="gemini.php" class="ai-preview" title="Prévisualisation de la page Google Gemini"
                        loading="lazy">
                    </iframe>

                </div>

                <br>
                <!-- Impact -->
                <p class="card-text text-justify">
                    <strong>Impact :</strong>
                    à compléter selon les résultats de la veille.
                </p>

                <!-- Avis personnel -->
                <p class="card-text text-justify">
                    <em>Mon avis :</em>
                    à compléter après les essais et les comparaisons.
                </p>

                <!-- Accès à la page complète -->
                <a href="gemini.php" class="btn ai-button">
                    Ouvrir la page Gemini
                </a>

            </div>

        </article>


        <!-- ================= CARTE 2 : CHATGPT ================= -->
        <article class="card mb-4 ai-card ai-chatgpt" id="chatgpt">

            <!-- Logo OpenAI -->
            <div class="ai-image-container">

                <img src="image/gif/GPT/GPT.gif" class="img-fluid ai-logo" id="imgbl2"
                    alt="Logo animé d'OpenAI et de ChatGPT" loading="lazy">

            </div>

            <div class="card-body">

                <h2 class="card-title">OpenAI — ChatGPT</h2>

                <h3 class="card-subtitle mb-3">
                    L'assistant conversationnel d'OpenAI
                </h3>

                <!-- Description -->
                <p class="card-text text-justify">
                    ChatGPT est un assistant conversationnel développé
                    par OpenAI. Il peut notamment aider à rédiger des
                    textes, à analyser des informations et à résoudre
                    des problèmes de programmation.
                </p>

                <!-- Capacités web -->
                <h4>Capacités en développement web</h4>

                <p class="card-text text-justify">
                    Cette partie permettra d'étudier sa capacité à
                    concevoir des pages HTML, à créer des feuilles de
                    style CSS, à développer des fonctionnalités en
                    JavaScript et à corriger des erreurs de code.
                </p>
                <!-- Prévisualisation de la page ChatGPT -->
                <div class="preview-container">

                    <h4 class="preview-title">Aperçu de la page ChatGPT</h4>

                    <iframe src="chategpt.php" class="ai-preview" title="Prévisualisation de la page ChatGPT"
                        loading="lazy">
                    </iframe>

                </div>

                <br>
                <!-- Impact -->
                <p class="card-text text-justify">
                    <strong>Impact :</strong>
                    à compléter selon les résultats de la veille.
                </p>

                <!-- Avis personnel -->
                <p class="card-text text-justify">
                    <em>Mon avis :</em>
                    à compléter après les essais et les comparaisons.
                </p>

                <!-- Accès à la page complète -->
                <a href="chategpt.php" class="btn ai-button">
                    Ouvrir la page ChatGPT
                </a>

            </div>

        </article>


        <!-- ================= CARTE 3 : CLAUDE ================= -->
        <article class="card mb-4 ai-card ai-claude" id="claude">

            <!-- Logo Claude -->
            <div class="ai-image-container">

                <img src="image/claude.png" class="img-fluid ai-logo" id="imgbl3"
                    alt="Logo de Claude, l'intelligence artificielle d'Anthropic" loading="lazy">

            </div>

            <div class="card-body">

                <h2 class="card-title">Claude</h2>

                <h3 class="card-subtitle mb-3">
                    L'intelligence artificielle d'Anthropic
                </h3>

                <!-- Description -->
                <p class="card-text text-justify">
                    Claude est une famille de modèles d'intelligence
                    artificielle développée par Anthropic. Elle peut
                    assister les utilisateurs dans la rédaction,
                    l'analyse de documents et la programmation.
                </p>

                <!-- Capacités web -->
                <h4>Capacités en développement web</h4>

                <p class="card-text text-justify">
                    Cette partie permettra d'étudier ses capacités
                    à générer du HTML et du CSS, à développer des
                    fonctionnalités web, à comprendre des projets
                    existants et à améliorer la structure du code.
                </p>
                <!-- Prévisualisation de la page Claude -->
                <div class="preview-container">

                    <h4 class="preview-title">Aperçu de la page Claude</h4>

                    <iframe src="claude.php" class="ai-preview" title="Prévisualisation de la page Claude"
                        loading="lazy">
                    </iframe>

                </div>

                <br>
                <!-- Impact -->
                <p class="card-text text-justify">
                    <strong>Impact :</strong>
                    à compléter selon les résultats de la veille.
                </p>

                <!-- Avis personnel -->
                <p class="card-text text-justify">
                    <em>Mon avis :</em>
                    à compléter après les essais et les comparaisons.
                </p>

                <!-- Accès à la page complète -->
                <a href="claude.php" class="btn ai-button">
                    Ouvrir la page Claude
                </a>

            </div>

        </article>

        <section class="local-transition" aria-labelledby="local-transition-title">
            <span class="local-transition__line" aria-hidden="true"></span>
            <div class="local-transition__content">
                <p class="local-transition__eyebrow">Changement d’approche</p>
                <h2 id="local-transition-title">Des assistants en ligne aux modèles locaux</h2>
                <p>
                    Les cartes suivantes présentent des outils qui permettent d’exécuter des modèles sur son propre
                    ordinateur.
                </p>
            </div>
            <span class="local-transition__line" aria-hidden="true"></span>
        </section>

        <!-- ================= CARTE 4 : OLLAMA ================= -->
        <article class="card mb-4 ai-card ai-Ollama" id="ollama">

            <!-- Logo Ollama -->
            <div class="ai-image-container">

                <img src="image/Ollama-logo2.png" class="img-fluid ai-logo" id="imgbl1" alt="Logo de Ollama"
                    loading="lazy">

            </div>

            <div class="card-body">

                <h2 class="card-title">Ollama</h2>

                <h3 class="card-subtitle mb-3">

                </h3>

                <!-- Description -->
                <p class="card-text text-justify">
                    Ollama est une famille de modèles d'intelligence
                    artificielle. Elle peut aider
                    à la rédaction, à l'analyse de documents et à la
                    programmation.
                </p>

                <!-- Capacités web -->
                <h4>Capacités en développement web</h4>

                <p class="card-text text-justify">
                    Cette partie permettra d'étudier ses capacités à
                    produire du HTML et du CSS, à générer du JavaScript,
                    à expliquer du code et à participer à la création
                    d'interfaces web.
                </p>
                <!-- Prévisualisation de la page Ollama -->
                <div class="preview-container">

                    <h4 class="preview-title">Aperçu de la page Ollama</h4>

                    <iframe src="Ollama.php" class="ai-preview" title="Prévisualisation de la page Ollama"
                        loading="lazy">
                    </iframe>

                </div>

                <br>
                <!-- Impact -->
                <p class="card-text text-justify">
                    <strong>Impact :</strong>
                    à compléter selon les résultats de la veille.
                </p>

                <!-- Avis personnel -->
                <p class="card-text text-justify">
                    <em>Mon avis :</em>
                    à compléter après les essais et les comparaisons.
                </p>

                <!-- Accès à la page complète -->
                <a href="Ollama.php" class="btn ai-button">
                    Ouvrir la page Ollama
                </a>

            </div>

        </article>

        <!-- ================= CARTE 5 : LM STUDIO ================= -->
        <article class="card mb-4 ai-card ai-lm-studio" id="lm-studio" aria-labelledby="lm-studio-title">
            <div class="card-body">
                <h2 class="card-title" id="lm-studio-title">LM Studio</h2>

                <h3 class="card-subtitle mb-3">
                    Exécuter des modèles de langage localement
                </h3>

                <p class="card-text text-justify">
                    LM Studio est une application de bureau qui permet de rechercher, télécharger et exécuter des
                    modèles
                    de langage sur son ordinateur. Elle propose une interface de conversation et permet aussi
                    d’interroger
                    des documents avec un modèle local.
                </p>

                <h4>Capacités en développement web</h4>
                <p class="card-text text-justify">
                    Un modèle chargé dans LM Studio peut être utilisé depuis une application grâce à un serveur local et
                    à des points d’accès compatibles avec les API OpenAI. Cela permet d’expérimenter avec un assistant
                    local pour expliquer du code ou aider à produire du HTML, du CSS et du JavaScript.
                </p>

                <p class="card-text text-justify">
                    <strong>Impact :</strong>
                    à compléter selon les résultats des essais.
                </p>

                <p class="card-text text-justify">
                    <em>Mon avis :</em>
                    à compléter après les essais et les comparaisons.
                </p>

                <div class="preview-container">
                    <h4 class="preview-title">Aperçu de la page LM Studio</h4>
                    <iframe src="LM Studio.php" class="ai-preview" title="Prévisualisation de la page LM Studio"
                        loading="lazy"></iframe>
                </div>

                <a href="LM Studio.php" class="btn ai-button">Ouvrir la page LM Studio</a>
            </div>
        </article>

    </main>

    <!-- ================= FOOTER ================= -->
    <footer class="site-footer text-center p-3 mt-auto">

        <a href="https://github.com/Gama339" target="_blank" rel="noopener noreferrer"
            aria-label="Visiter mon profil GitHub">

            <img src="image/github.png" width="50" height="50" alt="GitHub" title="Mon GitHub">

        </a>

        <p class="mt-2 mb-0">
            © <?= date('Y') ?> Antoine Carré
        </p>

    </footer>
    <script src="JS/horloge.js"></script>

</body>

</html>