# Symphonie

Site du projet **Symphonie**, construit sur **Symfony 7.4** (squelette de base, sans Twig).

## Prérequis

- PHP 8.2 ou plus (testé avec PHP 8.3)
- Composer 2

## Installation

```powershell
cd C:\Nymphoni
composer install
```

## Lancer le serveur

Double-clique sur `start.bat`, ou dans un terminal :

```powershell
cd C:\Nymphoni
php -S localhost:8000 -t public
```

Puis ouvre http://localhost:8000 dans ton navigateur. Ctrl+C arrête le serveur.

## Structure

```
Nymphoni/
├── src/
│   ├── Components/                # blocs de la page (classes PHP)
│   │   ├── Component.php          # classe de base abstraite
│   │   ├── Header.php             # site-header / site-title
│   │   ├── Menu.php               # site-menu / menu-list / menu-item / menu-link
│   │   ├── Content.php            # site-content / content-section / section-title / section-text
│   │   └── Footer.php             # site-footer / footer-text
│   ├── Controller/
│   │   └── HomeController.php     # route "/" : assemble la page
│   └── Kernel.php
├── public/
│   ├── index.php                  # point d'entrée Symfony
│   └── css/style.css              # styles des classes
├── config/                        # configuration Symfony
├── start.bat                      # lance le serveur de développement
└── composer.json
```

## Prochaines étapes

- Définir l'objectif fonctionnel de Symphonie
- Ajouter les pages et les données
