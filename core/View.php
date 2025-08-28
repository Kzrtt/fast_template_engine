<?php
// core/View.php
// Resolver de views estilo Laravel: view('admin.users.index')
// tenta views/admin/users/index.core.php, depois views/admin/users/index.php

final class View
{
    private static ?TemplateEngine $tpl = null;
    private static string $viewsDir;

    public static function configure(TemplateEngine $tpl, string $viewsDir): void
    {
        self::$tpl = $tpl;
        self::$viewsDir = rtrim($viewsDir, '/');
    }

    public static function render(string $name, array $ctx = [], bool $print = true): ?string
    {
        if (!self::$tpl) throw new RuntimeException('View not configured.');
        $rel = str_replace('.', '/', $name);
        $candidates = [
            self::$viewsDir . "/{$rel}.core.php",
            self::$viewsDir . "/{$rel}.php",
        ];
        foreach ($candidates as $file) {
            if (is_file($file)) {
                return self::$tpl->renderAuto($file, $ctx, $print);
            }
        }
        throw new RuntimeException("View not found: {$name}");
    }
}

/** Helper global opcional */
function view(string $name, array $ctx = [], bool $print = true): ?string
{
    return View::render($name, $ctx, $print);
}
