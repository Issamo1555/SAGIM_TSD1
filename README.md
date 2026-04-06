# Projet PHP structuré

Petit projet PHP pour étudiants, conçu pour l'apprentissage et le travail collaboratif sur GitHub.

## Objectif

- Montrer une structure de projet simple en PHP
- Organiser le code en modèle / contrôleur / vue
- Permettre une collaboration facile et claire

## Structure du projet

- `public/` : point d'entrée du site
- `src/` : logique métier et classes PHP
- `templates/` : vues HTML
- `data/` : stockage local des données

## Installation

1. Ouvrir un terminal dans ce dossier.
2. Installer l'autoload Composer :

```bash
composer install
```

3. Lancer le serveur de développement PHP :

```bash
php -S localhost:8000 -t public
```

4. Ouvrir `http://localhost:8000` dans le navigateur.

## Contribution

- Créez une branche par fonctionnalité : `git checkout -b feature/nom-fonctionnalite`
- Faites des commits clairs et courts
- Ouvrez une Pull Request pour partage et revue
- Ajoutez des tests ou améliorez la structure si nécessaire

## Améliorations possibles

- Ajouter l'édition de tâches
- Ajouter la gestion d'utilisateurs
- Remplacer le stockage JSON par une base de données
