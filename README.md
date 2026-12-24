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
    'username' => 'ADRESSE_DU_COMPTE_GOOGLE_WORKSPACE',
    'app_password' => 'MOT_DE_PASSE_APPLICATION_GOOGLE',
    'recipient' => 'contact@digitalio.fr',
];
```

Le compte expéditeur doit autoriser les mots de passe d’application. Le champ Répondre à contient l’adresse du visiteur. Pour valider la livraison, envoyer une demande depuis le domaine public et vérifier son arrivée dans la boîte de réception.

Pour un hébergement GitHub Pages, configurer la publication du contenu de `site/` et le domaine dans les paramètres Pages. Le fichier `site/CNAME` indique le domaine personnalisé. Le DNS et le certificat HTTPS se configurent auprès de l’hébergeur et du gestionnaire DNS.
