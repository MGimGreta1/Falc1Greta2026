<?php

declare(strict_types=1);

namespace App\Components;

class Header extends Component
{
    public function __construct(
        private string $title = 'Symphonie',
        private string $cssClass = 'site-header',
        private string $titleClass = 'site-title',
    ) {
    }

    public function render(): string
    {
        $title = htmlspecialchars($this->title, ENT_QUOTES, 'UTF-8');

        return "<header class=\"{$this->cssClass}\">\n"
            . "  <h1 class=\"{$this->titleClass}\">{$title}</h1>\n"
            . "</header>";
    }
}
