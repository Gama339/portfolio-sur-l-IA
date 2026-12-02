/*
 * Remplacez ces trois valeurs par celles de votre compte EmailJS.
 * Le fichier GUIDE-MESSAGERIE.md explique où les trouver.
 */
const EMAILJS_CONFIG = {
  publicKey: "VOTRE_PUBLIC_KEY",
  serviceId: "VOTRE_SERVICE_ID",
  templateId: "VOTRE_TEMPLATE_ID"
};

const contactForm = document.getElementById("contact-form");
const contactStatus = document.getElementById("contact-status");
const contactSuccess = document.getElementById("contact-success");
const submitButton = contactForm.querySelector('button[type="submit"]');
const sendAnotherButton = document.getElementById("send-another-message");
const emailJsConfigIsSet = Object.values(EMAILJS_CONFIG).every(
  (value) => value && !value.startsWith("VOTRE_")
);

function showStatus(message, type) {
  contactStatus.className = `alert alert-${type} mt-3 mb-0`;
  contactStatus.textContent = message;
  contactStatus.hidden = false;
}

if (emailJsConfigIsSet && window.emailjs) {
  emailjs.init({ publicKey: EMAILJS_CONFIG.publicKey });
} else if (!emailJsConfigIsSet) {
  submitButton.disabled = true;
  showStatus(
    "Le formulaire n’est pas encore configuré : ajoutez les identifiants de votre compte EmailJS dans JS/messagerie.js (voir GUIDE-MESSAGERIE.md).",
    "warning"
  );
} else {
  submitButton.disabled = true;
  showStatus(
    "Le service de messagerie n’a pas pu être chargé. Vérifiez votre connexion, puis rechargez la page.",
    "danger"
  );
}

contactForm.addEventListener("submit", async (event) => {
  event.preventDefault();

  if (!emailJsConfigIsSet || !window.emailjs) {
    showStatus(
      "L’envoi est indisponible. Vérifiez la configuration décrite dans GUIDE-MESSAGERIE.md.",
      "danger"
    );
    return;
  }

  submitButton.disabled = true;
  submitButton.textContent = "Envoi en cours…";
  showStatus("Votre message est en cours d’envoi…", "info");

  try {
    await emailjs.sendForm(
      EMAILJS_CONFIG.serviceId,
      EMAILJS_CONFIG.templateId,
      contactForm
    );
    contactForm.reset();
    contactForm.hidden = true;
    contactStatus.hidden = true;
    contactSuccess.hidden = false;
    contactSuccess.querySelector("h3").focus();
  } catch (error) {
    console.error("Échec de l’envoi EmailJS :", error);
    showStatus(
      "L’envoi a échoué. Votre message est conservé dans le formulaire : réessayez ou écrivez directement à antonio2.0carre@gmail.com.",
      "danger"
    );
  } finally {
    submitButton.disabled = !emailJsConfigIsSet || !window.emailjs;
    submitButton.textContent = "Envoyer le message";
  }
});

sendAnotherButton.addEventListener("click", () => {
  contactSuccess.hidden = true;
  contactForm.hidden = false;
  contactForm.querySelector("input").focus();
});
