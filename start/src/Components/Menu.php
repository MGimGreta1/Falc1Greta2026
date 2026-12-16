<?php

declare(strict_types=1);

namespace App\Components;

class Menu extends Component
{
    /**
     * @param array<int, array{label: string, href: string}> $items
     */
    public function __construct(
        private array $items = [],
        private string $cssClass = 'site-menu',
        private string $listClass = 'menu-list',
        private string $itemClass = 'menu-item',
        private string $linkClass = 'menu-link',
    ) {
    }

    public function render(): string
    {
        $lis = '';
        foreach ($this->items as $item) {
            $label = htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8');
            $href = htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8');
            $lis .= "    <li class=\"{$this->itemClass}\"><a class=\"{$this->linkClass}\" href=\"{$href}\">{$label}</a></li>\n";
        }

        return "<nav class=\"{$this->cssClass}\">\n"
            . "  <ul class=\"{$this->listClass}\">\n{$lis}  </ul>\n"
            . "</nav>";
    }
}
sdgndgsnqgtsn,r,rsnrs,shyr