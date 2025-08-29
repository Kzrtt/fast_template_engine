<?php
// core/ComponentEngine.php
final class ComponentEngine
{
    public function __construct(private string $basePath)
    {
        $this->basePath = rtrim($this->basePath, '/\\');
    }

    /** Escape HTML */
    public static function e(?string $v): string
    {
        return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8');
    }

    /** Converte array em atributos HTML */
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

    /** Renderiza um componente isolando o escopo */
    public function render(string $name, array $data = [], bool $print = true): ?string
    {
        $file = $this->basePath . DIRECTORY_SEPARATOR . $name . '.php';
        if (!is_file($file)) {
            throw new RuntimeException("Component not found: {$name}");
        }

        $runner = static function (string $__file__, array $__data__, bool $print) {
            ob_start();
            // Helpers disponíveis nos templates:
            $e = [ComponentEngine::class, 'e'];
            $attrs = [ComponentEngine::class, 'attrs'];
            include $__file__;
            $html = ob_get_clean();
            if ($print) { echo $html; return null; }
            return $html;
        };

        return $runner($file, $data, $print);
    }
}
