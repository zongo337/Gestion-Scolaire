<!--<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
-->

cat > README.md << 'ENDOFFILE'
#  ScolaritéProjet — Système de Gestion de Scolarité et de Notes (Cycle Primaire)

##  Sujet du projet

Application web de gestion d'un établissement primaire (CP1 au CM2).
Suivi financier (inscriptions, paiements, impayés) et pédagogique (notes, moyennes, classement).

---

## Membres du groupe

| Nom complet | Rôle |
|---|---|
| **[SAVADOGO MUSSOUNA]** 
| **[ZONGO MOUMOUNI]** 

---

##  Fonctionnalités

###  Authentification et Rôles
- Connexion sécurisée par email et mot de passe
- Deux rôles : admin (accès complet) et enseignant (sa classe uniquement)
- Middleware CheckRole de protection des routes

###  Gestion des élèves
- Inscription avec nom, prénom, date de naissance, sexe, photo, parent
- Liste avec recherche et filtre par classe
- Fiche détaillée, modification, suppression
- Relevé de notes imprimable par élève

###  Gestion des classes
- Création des niveaux CP1, CP2, CE1, CE2, CM1, CM2
- Configuration des frais de scolarité par classe
- Affectation d'un enseignant responsable
- Association de matières par classe (table pivot)

###  Gestion des matières
- Création, modification, suppression
- Coefficient et note maximale par matière
- Association aux classes

###  Gestion des paiements
- Enregistrement des versements par élève
- Calcul automatique du reste à payer
- Génération de reçu avec référence unique PAY-XXXXXXXX
- Vue dédiée aux élèves en situation d'impayés

###  Gestion des notes
- Saisie par matière, trimestre et année scolaire
- Saisie en masse pour toute une classe
- Calcul des moyennes trimestrielles pondérées (sur 10)
- Moyenne annuelle = (T1 + T2 + T3) / 3
- Décision automatique : Admis (>= 5) ou Redouble (< 5)

###  Tableau de bord
- Total élèves, classes, FCFA collectés, élèves impayés
- 5 derniers paiements
- 5 meilleures moyennes

###  Espace enseignant
- Notes et moyennes de sa classe uniquement
- Relevé de notes de ses élèves
- Accès refusé aux autres classes (403)

---

##  Structure de la base de données

| Table | Description |
|---|---|
| users | Administrateurs et enseignants |
| ecoles | Informations de l'établissement |
| classes | Classes de CP1 à CM2 avec frais |
| matieres | Matières avec coefficient et note max |
| classe_matiere | Pivot classes et matières |
| eleves | Élèves inscrits |
| paiements | Versements des parents |
| notes | Notes par élève, matière et trimestre |

---

##  Installation

### Prérequis
- PHP >= 8.3
- Composer >= 2.x
- Node.js >= 18.x et npm
- SQLite (inclus avec PHP) ou MySQL

### Étapes

**1. Cloner le dépôt**
\`\`\`bash
git clone https://github.com/<votre-username>/Gestion-scolaire.git
cd Gestion-scolaire
\`\`\`

**2. Installer les dépendances PHP**
\`\`\`bash
composer install
\`\`\`

**3. Configurer l'environnement**
\`\`\`bash
cp .env.example .env
php artisan key:generate
\`\`\`

**4. Base de données SQLite (par défaut)**
\`\`\`bash
touch database/database.sqlite
\`\`\`

**4. Base de données MySQL (optionnel)**

Modifier le fichier .env :
\`\`\`
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=scolarite_primaire
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe
\`\`\`

**5. Créer les tables et données de base**
\`\`\`bash
php artisan migrate
php artisan db:seed
\`\`\`

**6. Lien symbolique pour les photos**
\`\`\`bash
php artisan storage:link
\`\`\`

**7. Compiler les assets**
\`\`\`bash
npm install
npm run build
\`\`\`

**8. Lancer le serveur**
\`\`\`bash
php artisan serve
\`\`\`

Application disponible sur : http://127.0.0.1:8000

---

##  Comptes par défaut

Après php artisan db:seed :

| Rôle | Email | Mot de passe |
|---|---|---|
| Administrateur | admin@ecole.bf | password |

Les comptes enseignants se créent depuis : Configuration > Enseignants > Ajouter

---

##  Structure du projet

\`\`\`
Gestion-scolaire/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php           # Connexion / déconnexion
│   │   │   ├── DashboardController.php      # Tableau de bord admin
│   │   │   ├── EleveController.php          # CRUD élèves
│   │   │   ├── ClasseController.php         # CRUD classes
│   │   │   ├── MatiereController.php        # CRUD matières
│   │   │   ├── PaiementController.php       # Paiements + impayés + reçu
│   │   │   ├── NoteController.php           # Notes + moyennes + relevé
│   │   │   ├── EnseignantController.php     # Gestion comptes enseignants
│   │   │   ├── EnseignantNoteController.php # Notes espace enseignant
│   │   │   ├── EcoleController.php          # Infos établissement
│   │   │   └── ProfileController.php        # Profil utilisateur
│   │   └── Middleware/
│   │       └── CheckRole.php                # Protection routes par rôle
│   └── Models/
│       ├── User.php       # Auth + rôles
│       ├── Ecole.php      # Établissement
│       ├── Classe.php     # Classes scolaires
│       ├── Matiere.php    # Matières
│       ├── Eleve.php      # Élèves
│       ├── Note.php       # Notes
│       └── Paiement.php   # Paiements
├── database/
│   ├── migrations/        # 13 migrations
│   └── seeders/
│       └── DatabaseSeeder.php  # Admin + 6 classes + 6 matières
├── resources/views/
│   ├── layouts/app.blade.php
│   ├── dashboard.blade.php
│   ├── eleves/
│   ├── classes/
│   ├── matieres/
│   ├── paiements/
│   ├── notes/
│   ├── enseignant/
│   ├── enseignants/
│   └── ecoles/
└── routes/
    └── web.php
\`\`\`

---

##  Sécurité

- Authentification Laravel avec hachage bcrypt
- Middleware CheckRole protège chaque groupe de routes
- Isolation des données : enseignant limité à sa classe (403 sinon)
- Validation serveur sur tous les formulaires
- Protection CSRF sur tous les formulaires

---

##  Points techniques

### Calcul des moyennes
\`\`\`php
// Ramener sur 10
\$note_sur_10 = (\$note->note / \$note->matiere->note_sur) * 10;
\$moyenne = \$somme_notes_x_coeff / \$somme_coefficients;

// Moyenne annuelle
\$moyenne_annuelle = (\$moy_T1 + \$moy_T2 + \$moy_T3) / 3;
\$decision = \$moyenne_annuelle >= 5 ? 'Admis' : 'Redouble';
\`\`\`

### Saisie en masse des notes
\`\`\`php
Note::updateOrCreate(
    ['eleve_id' => ..., 'matiere_id' => ..., 'trimestre' => ..., 'annee_scolaire' => ...],
    ['note' => \$valeur]
);
\`\`\`

### Accesseurs Eloquent
\`\`\`php
// Eleve.php
public function getResteAPayerAttribute()  // Frais - Total payé
public function getMoyenneAttribute()       // Moyenne pondérée
\`\`\`

---

## 🗺️ Routes principales

| Méthode | URL | Rôle | Description |
|---|---|---|---|
| GET | /login | Public | Page de connexion |
| GET | /dashboard | Admin | Tableau de bord |
| GET/POST | /eleves | Admin | Liste et inscription |
| GET | /eleves/{id}/releve | Admin | Relevé de notes |
| GET/POST | /classes | Admin | Gestion des classes |
| GET/POST | /matieres | Admin | Gestion des matières |
| GET/POST | /paiements | Admin | Paiements |
| GET | /paiements/impayes | Admin | Liste impayés |
| GET | /paiements/{id}/recu | Admin | Reçu de paiement |
| GET | /notes | Admin | Notes par classe |
| POST | /notes/bulk | Admin | Saisie en masse |
| GET | /moyennes | Admin | Classement et moyennes |
| GET | /enseignant/notes | Enseignant | Notes de sa classe |
| GET | /enseignant/moyennes | Enseignant | Moyennes de sa classe |
