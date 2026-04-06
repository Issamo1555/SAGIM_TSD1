<?php

namespace App\View;

class View
{
    public function render(string $template, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        require __DIR__ . '/../../templates/' . $template;
    }
}
