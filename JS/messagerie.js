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
const submitButton = contactForm.querySelector('button[type="submit"]');
const emailJsConfigIsSet = Object.values(EMAILJS_CONFIG).every(
  (value) => value && !value.startsWith("VOTRE_")
);

if (emailJsConfigIsSet && window.emailjs) {
  emailjs.init({ publicKey: EMAILJS_CONFIG.publicKey });
}

contactForm.addEventListener("submit", async (event) => {
  event.preventDefault();

  if (!emailJsConfigIsSet || !window.emailjs) {
    contactStatus.textContent =
      "Le formulaire n’est pas encore configuré. Consultez GUIDE-MESSAGERIE.md.";
    return;
  }

  submitButton.disabled = true;
  contactStatus.textContent = "Envoi du message…";

  try {
    await emailjs.sendForm(
      EMAILJS_CONFIG.serviceId,
      EMAILJS_CONFIG.templateId,
      contactForm
    );
    contactStatus.textContent = "Votre message a bien été envoyé. Merci !";
    contactForm.reset();
  } catch (error) {
    console.error("Échec de l’envoi EmailJS :", error);
    contactStatus.textContent =
      "L’envoi a échoué. Réessayez plus tard ou écrivez directement à antonio2.0carre@gmail.com.";
  } finally {
    submitButton.disabled = false;
  }
});
