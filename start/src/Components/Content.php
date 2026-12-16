<?php

declare(strict_types=1);

namespace App\Components;

class Content extends Component
{
    /**
     * @param array<int, array{id: string, title: string, text: string}> $sections
     */
    public function __construct(
        private array $sections = [],
        private string $cssClass = 'site-content',
        private string $sectionClass = 'content-section',
        private string $titleClass = 'section-title',
        private string $textClass = 'section-text',
    ) {
    }

    public function render(): string
    {
        $html = '';
        foreach ($this->sections as $section) {
            $id = htmlspecialchars($section['id'], ENT_QUOTES, 'UTF-8');
            $title = htmlspecialchars($section['title'], ENT_QUOTES, 'UTF-8');
            $text = htmlspecialchars($section['text'], ENT_QUOTES, 'UTF-8');
            $html .= "  <section class=\"{$this->sectionClass}\" id=\"{$id}\">\n"
                . "    <h2 class=\"{$this->titleClass}\">{$title}</h2>\n"
                . "    <p class=\"{$this->textClass}\">{$text}</p>\n"
                . "  </section>\n";
        }

        return "<main class=\"{$this->cssClass}\">\n{$html}</main>";
    }
}
