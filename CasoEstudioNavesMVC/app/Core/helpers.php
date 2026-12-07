<?php
declare(strict_types=1);
// Escapar texto al imprimirlo dentro de HTML.
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
