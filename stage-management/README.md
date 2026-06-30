# StageLink v3 — Guide Complet

## 🚀 Installation (5 minutes)

### Étape 1 — Copier les fichiers
Placez le dossier `stage-management/` dans :
- XAMPP : `C:/xampp/htdocs/stage-management/`
- WAMP  : `C:/wamp64/www/stage-management/`

### Étape 2 — Base de données
1. Ouvrez `http://localhost/phpmyadmin`
2. Créez une base nommée `stagelink`
3. Importez `database/schema.sql` (tables)
4. Importez `database/seed.sql` (données demo)

### Étape 3 — Configuration
Éditez `config/database.php` si nécessaire :
```php
define('DB_USER', 'root');  // votre user MySQL
define('DB_PASS', '');      // votre mot de passe MySQL
```

### Étape 4 — Accéder au site
`http://localhost/stage-management/login.php`

## 🔑 Comptes de démonstration (mot de passe : `password`)
| Rôle | Email |
|------|-------|
| Étudiant | amira@student.ma |
| Entreprise | hr@orange.ma |
| Admin | admin@stagelink.ma |

---

## 🖼️ GUIDE POUR AJOUTER VOS IMAGES

### 1. Image de fond de la page de connexion (Auth Background)
**Fichier cible :** `assets/images/auth-bg.jpg`
**Dimensions recommandées :** 1920×1080px minimum
**Format :** JPG ou WEBP

Pour activer votre image, ouvrez `assets/css/auth.css`
et remplacez dans `.auth-wrapper` :
```css
/* AVANT (dégradé de remplacement) : */
background-image: linear-gradient(135deg, #4B0082 0%, ...);

/* APRÈS (votre image) : */
background-image:
  linear-gradient(135deg, rgba(45,0,87,0.85) 0%, rgba(75,0,130,0.80) 100%),
  url('../images/auth-bg.jpg');
background-size: cover;
background-position: center center;
```

### 2. Image Hero Banner du dashboard étudiant
**Fichier cible :** `assets/images/hero-banner.jpg`
**Dimensions recommandées :** 1400×400px
**Format :** JPG ou WEBP

Pour activer, ouvrez `assets/css/dashboard.css`
et modifiez `.hero-banner` :
```css
background:
  linear-gradient(135deg, rgba(45,0,87,0.92) 0%, rgba(107,63,160,0.88) 100%),
  url('../images/hero-banner.jpg');
background-size: cover;
background-position: center;
```

### 3. Logo du site
**Fichier cible :** `assets/images/logo.png`
**Dimensions :** 200×200px (carré)

Dans `includes/sidebar.php`, remplacez l'icône :
```html
<!-- Remplacer : -->
<i class="fas fa-graduation-cap"></i>
<!-- Par : -->
<img src="/assets/images/logo.png" alt="StageLink Logo"
     style="width:26px;height:26px;object-fit:contain">
```

### 4. Logos des entreprises
Uploadez via l'espace entreprise → "Profil entreprise" → "Changer le logo"
- Les logos sont stockés automatiquement dans `uploads/logos/`
- Formats acceptés : JPG, PNG, WEBP, SVG
- Taille recommandée : 200×200px

### 5. Avatars des étudiants
Uploadez via l'espace étudiant → "Mon profil" → "Changer la photo"
- Stockés dans `uploads/logos/`
- Formats : JPG, PNG, WEBP

---

## 🐛 Corrections de bugs apportées

### Bug 1 — Page blanche après connexion
**Cause :** `session_start()` appelé après un `echo` ou output HTML
**Solution :** `session.php` centralisé chargé EN PREMIER, avant tout HTML.
Chaque `header()` est maintenant suivi d'un `exit` obligatoire.

### Bug 2 — Session persistante / reconnexion automatique
**Cause :** `session_destroy()` seul ne suffit pas, le cookie de session restait actif.
**Solution :** `logout.php` appelle `destroySession()` qui fait les 3 étapes :
1. `$_SESSION = []` — vide les variables
2. `setcookie(session_name(), '', time()-42000)` — efface le cookie navigateur
3. `session_destroy()` — détruit côté serveur

### Bug 3 — Liaisons entre pages
**Solution :** Chaque page protégée commence par `requireRole('student|company|admin')`
qui vérifie la session ET redirige si nécessaire.

---

## 📁 Structure du projet
```
stage-management/
├── config/
│   ├── database.php      ← Connexion PDO (configurer ici)
│   └── app.php
├── includes/
│   ├── session.php       ← session_start() centralisé (FIX bug page blanche)
│   ├── auth.php          ← loginUser() / registerUser()
│   ├── functions.php     ← Utilitaires globaux
│   ├── header.php        ← <head> HTML + CSS
│   ├── footer.php        ← JS + </body></html>
│   ├── sidebar.php       ← Navigation latérale
│   └── navbar.php        ← Barre du haut
├── assets/
│   ├── css/
│   │   ├── style.css     ← Variables, badges, boutons
│   │   ├── auth.css      ← Page login/register (image fond ici)
│   │   ├── dashboard.css ← Sidebar, topbar, KPIs, cards
│   │   └── responsive.css
│   ├── js/
│   │   ├── main.js       ← Sidebar mobile, notifications, toasts
│   │   ├── search.js     ← Recherche AJAX temps réel
│   │   ├── ajax.js       ← Candidatures, mise à jour statuts
│   │   └── dashboard.js  ← Compteurs animés, drag & drop
│   └── images/           ← ← ← PLACEZ VOS IMAGES ICI
│       ├── auth-bg.jpg   (image fond login)
│       ├── hero-banner.jpg (image fond dashboard)
│       └── logo.png      (logo du site)
├── student/              ← Pages espace étudiant
├── company/              ← Pages espace entreprise
├── admin/                ← Pages espace admin
├── ajax/                 ← Endpoints API JSON
├── database/
│   ├── schema.sql        ← Structure des tables
│   └── seed.sql          ← Données de démonstration
├── uploads/
│   ├── cvs/              ← CVs des étudiants
│   └── logos/            ← Logos entreprises + avatars
├── login.php
├── register.php
├── logout.php            ← FIX session persistante
└── index.php             ← Redirection selon le rôle
```
