# Connecter le formulaire du portfolio à EmailJS

Le formulaire de `messagerie.html` utilise EmailJS pour envoyer les messages depuis le navigateur. Le compte et ses identifiants sont propres à votre configuration : ils ne sont pas inclus dans le dossier. Le code est prêt à les recevoir dans `JS/messagerie.js`.

## 1. Créer un service de messagerie

Dans votre tableau de bord EmailJS, ajoutez un service de messagerie et connectez l’adresse qui doit recevoir les messages. Vérifiez le service auprès du fournisseur, puis copiez son identifiant **Service ID**. service_z4mj7ud

## 2. Créer le modèle de courriel

Créez un modèle de courriel dans EmailJS. Configurez-le ainsi :

- **To Email** : `antonio2.0carre@gmail.com`
- **From Name** : `{{from_name}}`
- **Reply To** : `{{reply_to}}`
- **Subject** : `Message depuis le portfolio — {{from_name}}`
- **Contenu** : incluez `{{from_name}}`, `{{reply_to}}` et `{{message}}` pour retrouver le nom, l’adresse de réponse et le message saisis.

Copiez ensuite le **Template ID** de ce modèle. Les noms entre doubles accolades doivent correspondre aux attributs `name` des champs dans le formulaire.

## 3. Renseigner les identifiants dans le projet

Dans EmailJS, trouvez la **Public Key** de votre compte, généralement dans les paramètres du compte. Ouvrez ensuite `JS/messagerie.js` et remplacez les trois valeurs d’exemple :

```js
const EMAILJS_CONFIG = {
  publicKey: "L9Yv1NY4tMMPENJBB",
  serviceId: "service_z4mj7ud",
  templateId: "template_ylkrqjo"
};
```

Mettez la Public Key, le Service ID et le Template ID copiés depuis votre compte. Gardez les guillemets. La Public Key est prévue pour l’intégration navigateur. **N’ajoutez pas de clé privée, mot de passe de boîte mail ou identifiant SMTP dans ce fichier.**

## 4. Tester le formulaire

Ouvrez `messagerie.html` depuis le site servi localement ou depuis le site publié, remplissez les trois champs et envoyez un message de test. Vérifiez sa réception et le dossier indésirable. En cas d’échec, contrôlez les trois identifiants, les variables du modèle et la configuration du service dans EmailJS.

Le formulaire affiche clairement l’état de chargement ou l’erreur. Quand EmailJS confirme l’envoi, les champs sont effacés et remplacés par une confirmation visible. Le bouton « Envoyer un autre message » permet de revenir au formulaire. En cas d’échec, le texte saisi reste présent pour pouvoir réessayer. Si les valeurs d’exemple sont encore présentes, l’envoi reste désactivé et la page indique qu’il faut terminer la configuration.

## Fichiers concernés

- `messagerie.html` : formulaire et chargement du SDK navigateur EmailJS.
- `JS/messagerie.js` : identifiants de compte et envoi du formulaire.

## Documentation officielle

- [Tutoriel officiel EmailJS pour créer un formulaire de contact](https://www.emailjs.com/docs/tutorial/creating-contact-form/)
- [Documentation officielle de `sendForm`](https://www.emailjs.com/docs/sdk/send-form/)
- [Configuration de la Public Key](https://www.emailjs.com/docs/sdk/options/)
