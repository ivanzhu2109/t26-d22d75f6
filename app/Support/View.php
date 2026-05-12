<?php
declare(strict_types=1);

namespace App\Support;

final class View
{
    public function __construct(private readonly string $templateDir)
    {
    }

    public function render(string $template, array $data = []): string
    {
        $path = $this->templateDir . '/' . ltrim($template, '/') . '.php';
        if (!is_file($path)) {
            throw new \RuntimeException('Missing view template: ' . $template);
        }

        extract($data, EXTR_SKIP);
        ob_start();
        require $path;
        return (string) ob_get_clean();
    }

    public function page(string $title, string $template, array $data = [], int $status = 200): Response
    {
        $content = $this->render($template, $data);
        $html = $this->render('layout', $data + [
            'title' => $title,
            'content' => $content,
        ]);

        return Response::html($html, $status);
    }
}

