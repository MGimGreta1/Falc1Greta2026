@echo off
rem Lance le serveur de développement Symfony (sans Symfony CLI).
rem Ouvre ensuite http://localhost:8000 dans ton navigateur.
cd /d "%~dp0"
echo Symphonie demarre sur http://localhost:8000
echo Pour arreter le serveur : Ctrl+C
php -S localhost:8000 -t public
