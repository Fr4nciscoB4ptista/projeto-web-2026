<?php
// Devolve as estrelas de uma qualificação (1 a 5), por exemplo ★★★★☆ para 4
function estrelas(int $n): string
{
    $n = max(0, min(5, $n));
    return '<span role="img" aria-label="' . $n . ' de 5" class="whitespace-nowrap">'
        . '<span class="text-yellow-400">' . str_repeat('★', $n) . '</span>'
        . '<span class="text-slate-600">' . str_repeat('☆', 5 - $n) . '</span></span>';
}
