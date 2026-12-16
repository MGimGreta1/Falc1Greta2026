<?php

declare(strict_types=1);

namespace App\Components;

/**
 * Classe de base de tous les composants de la page.
 */
abstract class Component
{
    abstract public function render(): string;
}
