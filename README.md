# AXYLAN

Site statique destiné à **https://axylan.digitalio.fr/**. Déployer le dossier `site/` à la racine du domaine.

- `/` contient la vitrine, le contact et la demande de démonstration.
- `/aide/` contient le centre d’aide et ses 40 articles. Les articles et rubriques disposent de leurs propres pages.
- Le formulaire envoie les coordonnées et le téléphone via Google Workspace. Le destinataire par défaut est `contact@digitalio.fr`.
- Les boutons de connexion pointent vers le TMS de préproduction. Remplacer cette adresse dans les pages HTML lorsque l’URL de connexion en production est disponible.

Pour prévisualiser avec Python, lancer `python -m http.server 4174 --directory site`, puis ouvrir `http://localhost:4174/`.

## Envoi du formulaire sur IONOS

Utiliser PHP 8.1 ou supérieur. Avant le transfert, exécuter `composer install --no-dev --optimize-autoloader` dans le dépôt et inclure `site/api/vendor/` dans le dossier déployé. Publier le dossier `site/` sous HTTPS. Le serveur doit pouvoir joindre `smtp.gmail.com:587` via STARTTLS.

Créer le fichier `.axylan-mail.php` **un niveau au-dessus du dossier public**. Par exemple, si le site est servi depuis `/clickandbuilds/Axylan`, placer le fichier dans `/clickandbuilds/`. Restreindre sa lecture au compte d’hébergement et vérifier que ce dossier parent ne correspond à la racine publique d’aucun autre domaine. Ne jamais déposer ce fichier sur GitHub.

```php
<?php
return [
    'username' => 'contact@digitalio.fr',
    'app_password' => 'MOT_DE_PASSE_APPLICATION_GOOGLE',
    'recipient' => 'contact@digitalio.fr',
];
```

Le compte expéditeur doit autoriser les mots de passe d’application. Le champ Répondre à contient l’adresse du visiteur. Pour valider la livraison, envoyer une demande depuis le domaine public et vérifier son arrivée dans la boîte de réception.

## Publication automatique sur IONOS

Le workflow **Publier AXYLAN sur IONOS** démarre après un push sur `main` ou depuis **Actions → Run workflow**. Il installe PHPMailer, transfère le site par SFTP et contrôle la vitrine, l’aide et la route PHP en HTTPS sans envoyer d’e-mail.

Dans **Settings → Secrets and variables → Actions**, créer les secrets de dépôt suivants.

| Secret | Valeur |
| --- | --- |
| `IONOS_SFTP_HOST` | Nom du serveur dans **IONOS → Hébergement → SFTP & SSH** |
| `IONOS_SFTP_USER` | Identifiant SFTP IONOS |
| `IONOS_SFTP_PASSWORD` | Mot de passe du compte SFTP IONOS |
| `IONOS_SFTP_KNOWN_HOSTS` | Ligne OpenSSH de la clé hôte du serveur. Vérifier son empreinte avec IONOS ou une connexion de confiance avant de l’enregistrer. |

Dans l’onglet **Variables**, créer `IONOS_SFTP_DIRECTORY` avec le chemin du dossier public tel qu’il apparaît pour ce compte SFTP. Utiliser un compte limité au dossier AXYLAN si possible. Si le compte voit tout l’espace Web et que le domaine pointe vers `/clickandbuilds/Axylan`, utiliser ce chemin.

Activer le certificat SSL pour `axylan.digitalio.fr` dans IONOS avant le premier contrôle HTTPS. Le workflow transfère les fichiers du site et laisse en place les autres fichiers présents sur l’hébergement. Le mot de passe d’application Google reste dans la configuration privée décrite ci-dessus.
