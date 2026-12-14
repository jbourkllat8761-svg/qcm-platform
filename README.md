# EasyQCM

**Plateforme de gestion des QCM et des examens en ligne**

Projet universitaire de Génie Informatique, École Supérieure de Technologie d'Essaouira (EST Essaouira), année 2026/2027.

EasyQCM permet aux professeurs de créer et organiser des QCM (exercices et examens), et aux étudiants de les passer en ligne avec correction automatique et calcul des notes.

## Fonctionnalités

**Professeur**
- Se connecter et accéder à son tableau de bord (statistiques, QCM récents)
- Créer, modifier et supprimer des QCM (exercices ou examens)
- Ajouter les questions, les propositions de réponses, la bonne réponse et le barème
- Définir la durée, la période d'accessibilité et choisir les étudiants autorisés
- Consulter les résultats des étudiants (note, bonnes réponses, statut)

**Étudiant**
- Se connecter et consulter les QCM auxquels il a accès
- Répondre question par question, revenir en arrière et modifier ses réponses avant de terminer
- Consulter ses résultats

**Règles des QCM**

| | Exercice | Examen |
|---|---|---|
| Durée | facultative | obligatoire |
| Tentatives | illimitées | une seule |
| Correction | automatique, détaillée | automatique, sans afficher les bonnes réponses |

- Les questions et les propositions sont mélangées à chaque tentative.
- Chronomètre avec soumission automatique à la fin du temps.
- Mesures de prévention contre la fraude pendant les examens : copier/coller et clic droit désactivés, avertissement en cas de changement d'onglet, suivi des événements de navigation.

**Sécurité** : authentification par e-mail et mot de passe, mots de passe hachés, rôles professeur / étudiant, pages protégées selon le rôle, validation des données, protection CSRF, vérification des autorisations d'accès aux examens.

## Technologies

Laravel (back-end), PHP, MySQL, HTML5, CSS3, JavaScript, Bootstrap, XAMPP, Visual Studio Code, Git et GitHub.

## Installation

**Prérequis** : PHP 8.2 ou plus, Composer, XAMPP (Apache et MySQL).

1. Cloner le projet :
   ```bash
   git clone https://github.com/jbourkllat8761-svg/qcm-platform.git
   cd qcm-platform
   ```
2. Installer les dépendances :
   ```bash
   composer install
   ```
3. Créer le fichier de configuration et la clé de l'application :
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
   (sous Linux ou macOS : `cp .env.example .env`)
4. Démarrer **Apache** et **MySQL** dans XAMPP.
5. Créer une base de données nommée `easyqcm` (interclassement `utf8mb4_unicode_ci`) depuis phpMyAdmin.
6. Vérifier dans le fichier `.env` :
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=easyqcm
   DB_USERNAME=root
   DB_PASSWORD=
   APP_TIMEZONE=Africa/Casablanca
   ```
7. Créer les tables et les données de test :
   ```bash
   php artisan migrate:fresh --seed
   ```
8. Lancer l'application :
   ```bash
   php artisan serve
   ```
   Puis ouvrir http://127.0.0.1:8000

## Comptes de test

Mot de passe commun : `password` (**uniquement pour le développement et la démonstration**).

| Nom | E-mail | Rôle |
|---|---|---|
| Professeur Test | prof@est.ma | professeur |
| Aya Benali | aya.benali@est.ma | étudiant |
| Youssef Idrissi | youssef.idrissi@est.ma | étudiant |
| Salma Fassi | salma.fassi@est.ma | étudiant |
| Omar Alaoui | omar.alaoui@est.ma | étudiant |

## Pages principales

| Page | Adresse |
|---|---|
| Connexion | `/login` |
| Connexion administrateur | `/admin/login` |
| Tableau de bord professeur | `/professeur/dashboard` |
| Mes QCM (professeur) | `/professeur/qcm` |
| Créer un QCM | `/professeur/qcm/create` |
| Résultats des étudiants | `/professeur/resultats` |
| Tableau de bord étudiant | `/etudiant/dashboard` |
| Mes QCM (étudiant) | `/etudiant/qcm` |
| Mes résultats | `/etudiant/resultats` |

## Base de données

Tables : `users`, `exams`, `questions`, `options`, `exam_student`, `exam_attempts`, `student_answers`, `attempt_events`.

- Un professeur crée plusieurs QCM ; un QCM contient plusieurs questions ; une question a plusieurs propositions dont une seule est correcte.
- Un QCM est accessible à plusieurs étudiants autorisés (`exam_student`).
- Une tentative (`exam_attempts`) appartient à un étudiant et à un QCM ; elle contient plusieurs réponses (`student_answers`) et les événements anti-fraude détectés (`attempt_events`).

## Organisation de l'équipe

| Rôle | Membre |
|---|---|
| Front-end et design | Jamila Bourkllat |
| Base de données | Hafida Lachifa |
| Back-end | Hafsa Zouhir |

Travail réalisé avec Git et GitHub : une branche par partie (`front`, `feature/database`, `feature/backend`), fusionnées dans `main` par Pull Request.