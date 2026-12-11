<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Portfolio — Antoine Carré</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="CSS/bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" defer></script>

  <!-- Ton CSS personnalisé -->
  <link rel="stylesheet" href="CSS/CSS_porte_folio.css">
  <link rel="stylesheet" href="CSS/horloge.css">
  <link rel="stylesheet" href="CSS/popup.css">
</head>

<body>
  <header class="container py-4">
    <div class="d-flex align-items-center justify-content-between">
      <h1 class="h3 mb-0" id="AcT">Bienvenue sur le portfolio d'Antoine Carré</h1>
      <div class="blackout-sidebar-time">

        <p id="blackout-horloge" class="blackout-sidebar-clock" aria-label="Heure_locale">
          --:--:--
        </p>

      </div>
      <nav>
        <!-- <a class="btn btn-primary me-2" href="index.php">Accueil</a> -->
        <a class="btn btn-primary" href="velle_technologique.php">Veille technologique</a>
      </nav>
    </div>
  </header>

  <main class="container my-4">
    <figure class="text-center">
      <img src="image/image-CV-figma2.webp" class="img-fluid" alt="Oups unr erreur est sur venue ">
      <figcaption class="small text-muted mt-2"></figcaption>
    </figure>

    <section class="my-4">
      <div class="accordion accordion-flush" id="accordionFlushExample">
        <!-- ITEM 1 -->
        <div class="accordion-item">
          <h2 class="accordion-header" id="headingOne">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
              data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
              Informations personnelles
            </button>
          </h2>
          <div id="flush-collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne"
            data-bs-parent="#accordionFlushExample">
            <div class="accordion-body">
              <p><strong>Nom :</strong> Carré</p>
              <p><strong>Prénom :</strong> Antoine</p>
              <p><strong>Âge :</strong> 20 ans</p>
              <p><strong>Adresse :</strong> 59230 Saint-Amand-les-Eaux</p>
            </div>
          </div>
        </div>

        <!-- ITEM 2 -->
        <div class="accordion-item">
          <h2 class="accordion-header" id="headingTwo">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
              data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
              Formations
            </button>
          </h2>
          <div id="flush-collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
            data-bs-parent="#accordionFlushExample">
            <div class="accordion-body">
              <p><strong>BTS SIO SLAM</strong> au lycée Dampierre de Valenciennes (2025–2028).</p><a
                href="https://www.onisep.fr/ressources/univers-formation/formations/post-bac/bts-services-informatiques-aux-organisations-option-b-solutions-logicielles-et-applications-metiers"
                target="_blank">
                <h6>plus d'info sur le diplôme</h6>
              </a>
              <p><strong>BAC MELEC</strong> mention Bien, au lycée Dampierre de Valenciennes (2024–2025).</p>
            </div>
          </div>
        </div>

        <!-- ITEM 3 -->
        <div class="accordion-item">
          <h2 class="accordion-header" id="headingThree">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
              data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
              Compétences
            </button>
          </h2>
          <div id="flush-collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
            data-bs-parent="#accordionFlushExample">
            <div class="accordion-body">
              <p>Langages : HTML, CSS, PHP, Python, Java, JavaScript et MySQL.</p>
            </div>
          </div>
        </div>

        <!-- ITEM 4 -->
        <div class="accordion-item">
          <h2 class="accordion-header" id="headingFour">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
              data-bs-target="#flush-collapseFour" aria-expanded="false" aria-controls="flush-collapseFour">
              Expériences professionnelles
            </button>
          </h2>
          <div id="flush-collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour"
            data-bs-parent="#accordionFlushExample">
            <div class="accordion-body">
              <p><strong>2024–2025 :</strong> Stage auprès de la Mairie de Saint Amand les Eaux. Mission : gestion des
                réseaux & développement web.</p>
              <p><strong>2023–2024 :</strong> Stage - Rexel (Valenciennes). Mission : inventaire et mise en rayon.</p>
              <p><strong>2023–2024 :</strong> Stage - CLG ELEC (Fontenay-le-Comte). Missions : rénovation électrique,&
                chantiers d'installation de maison neufs.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="my-4 d-flex gap-2">
      <a class="btn btn-success" href="CV/CV_porte_folio.pdf" target="_blank" rel="noopener">Télécharger mon CV</a>
      <a class="btn btn-outline-primary" href="velle_technologique.php">Voir ma veille technologique</a>
      <button class="btn btn-outline-secondary" type="button" data-bs-toggle="modal" data-bs-target="#contactModal">Me
        contacter</button>
    </section>

    <div class="modal fade contact-modal" id="contactModal" tabindex="-1" aria-labelledby="contactModalTitle"
      aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
          <div class="modal-header">
            <h2 class="modal-title h5" id="contactModalTitle">Me contacter</h2>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
              aria-label="Fermer"></button>
          </div>
          <div class="modal-body">
            <p>
              Vous pouvez utiliser le formulaire ci-dessous pour m’envoyer un message. Je vous répondrai dans les
              meilleurs délais.

            </p>

            <form id="contact-form">
              <div class="mb-3">
                <label class="form-label" for="contact-nom">Nom et prénom</label>
                <input class="form-control" type="text" id="contact-nom" name="from_name" autocomplete="name" required>
              </div>
              <div class="mb-3">
                <label class="form-label" for="contact-email">Votre adresse e-mail</label>
                <input class="form-control" type="email" id="contact-email" name="reply_to" autocomplete="email"
                  required>
              </div>
              <div class="mb-3">
                <label class="form-label" for="contact-message">Votre message</label>
                <textarea class="form-control" id="contact-message" name="message" rows="5" required></textarea>
              </div>
              <button class="btn btn-primary" type="submit">Envoyer le message</button>
              <div class="alert mt-3 mb-0" id="contact-status" role="status" aria-live="polite" hidden></div>
            </form>

            <div class="alert alert-success mb-0" id="contact-success" role="status" aria-live="polite" hidden>
              <h3 class="h5" tabindex="-1">Message envoyé</h3>
              <p>Votre message a bien été transmis. Merci pour votre prise de contact.</p>
              <button class="btn btn-outline-success" id="send-another-message" type="button">
                Envoyer un autre message
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <footer class="site-footer text-center p-3 mt-auto">

    <a href="https://github.com/Gama339" target="_blank" rel="noopener noreferrer"
      aria-label="Visiter mon profil GitHub">

      <img src="image/github.png" width="50" height="50" alt="GitHub" title="Mon GitHub">

    </a>

    <p class="mt-2 mb-0">
      © <?= date('Y') ?> Antoine Carré
    </p>

  </footer>
  <script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@5/dist/email.min.js"></script>
  <script src="JS/messagerie.js"></script>
  <script src="JS/horloge.js"></script>

</body>

</html>