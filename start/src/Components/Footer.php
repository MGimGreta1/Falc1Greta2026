<?php

declare(strict_types=1);

namespace App\Components;

class Footer extends Component
{
    public function __construct(
        private string $text = '',
        private string $cssClass = 'site-footer',
        private string $textClass = 'footer-text',
    ) {
    }

    public function render(): string
    {
        $text = htmlspecialchars($this->text, ENT_QUOTES, 'UTF-8');

        return "<footer class=\"{$this->cssClass}\">\n"
            . "  <p class=\"{$this->textClass}\">{$text}</p>\n"
            . "</footer>";
    }
}
