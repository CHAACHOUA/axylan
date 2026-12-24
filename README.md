# AXYLAN

Site statique destiné à **https://axylan.digitalio.com/**. Déployer le dossier `site/` à la racine du domaine.

- `/` contient la vitrine, le contact et la demande de démonstration.
- `/aide/` contient le centre d’aide et ses 40 articles. Les articles et rubriques disposent de leurs propres pages.
- Le formulaire de contact prépare un brouillon destiné à `contact@digitalio.fr`.
- Les boutons de connexion pointent vers le TMS de préproduction. Remplacer cette adresse dans les pages HTML lorsque l’URL de connexion en production est disponible.

Pour prévisualiser avec Python, lancer `python -m http.server 4174 --directory site`, puis ouvrir `http://localhost:4174/`.

Pour un hébergement GitHub Pages, configurer la publication du contenu de `site/` et le domaine dans les paramètres Pages. Le fichier `site/CNAME` indique le domaine personnalisé. Le DNS et le certificat HTTPS se configurent auprès de l’hébergeur et du gestionnaire DNS.
