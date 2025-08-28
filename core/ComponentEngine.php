<?php
final class ComponentEngine
{
    private string $basePath;

    public function __construct(string $basePath)
    {
        $this->basePath = rtrim($basePath, "/\\");
    }

    public static function e(?string $v): string
    {
        return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8');
    }

    public static function attrs(array $attrs): string
    {
        $out = [];
        foreach ($attrs as $k => $v) {
            if ($v === false || $v === null) continue;
            if ($v === true) { $out[] = $k; continue; }
            $out[] = sprintf('%s="%s"', $k, self::e((string)$v));
        }
        return $out ? ' ' . implode(' ', $out) : '';
    }

    public function render(string $name, array $data = [], bool $print = true): ?string
    {
        $file = $this->basePath . DIRECTORY_SEPARATOR . $name . '.php';
        if (!is_file($file)) {
            throw new RuntimeException("Component not found: $name");
        }

        $renderer = function (string $__file__, array $__data__) {
            $e     = fn($v)       => ComponentEngine::e($v);
            $attrs = fn(array $a) => ComponentEngine::attrs($a);
            ob_start();
            include $__file__;
            return ob_get_clean();
        };

        $html = $renderer($file, $data);
        if ($print) { echo $html; return null; }
        return $html;
    }
}
