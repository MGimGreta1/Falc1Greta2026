<?php

declare(strict_types=1);

namespace App\Controller;

use App\Components\Content;
use App\Components\Footer;
use App\Components\Header;
use App\Components\Menu;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function index(): Response
    {
        $header = new Header('Projet Greta placeholder');

        $menu = new Menu([
            ['label' => 'Accueil', 'href' => '#accueil'],
            ['label' => 'À propos', 'href' => '#apropos'],
            ['label' => 'Contact', 'href' => '#contact'],
            ['label' => 'Prise de rendez-vous', 'href' => '#rdv']
        ]);

        $content = new Content([
            ['id' => 'pageMilieu', 'title' => 'Bienvenue', 'text' => 'Contenu principal de la page du Greta.'],
        ]);

        $footer = new Footer('© '.date('Y').' Footer de la age.');

        $html = <<<HTML
        <!DOCTYPE html>
        <html lang="fr">
        <head>
          <meta charset="UTF-8">
          <meta name="viewport" content="width=device-width, initial-scale=1.0">
          <title>Symphonie</title>
          <link rel="stylesheet" href="/css/style.css">
        </head>
        <body>
          {$header->render()}
          {$menu->render()}
          {$content->render()}
          {$footer->render()}
        </body>
        </html>
        HTML;

        return new Response($html);
    }
}
