<?php
// core/TemplateEngine.php
final class TemplateEngine
{
    public function __construct(
        private ComponentEngine $engine,
        private ?string $cacheDir = null
    ) {}

    public function renderAuto(string $viewPath, array $ctx = [], bool $print = true): ?string
    {
        if (!is_file($viewPath)) {
            throw new RuntimeException("View not found: $viewPath");
        }
        $src = file_get_contents($viewPath);
        if ($src === false) {
            throw new RuntimeException("Unable to read: $viewPath");
        }

        if ($this->isFastTemplate($viewPath) || $this->shouldCompile($src)) {
            if ($this->cacheDir) {
                $compiledPath = $this->ensureCompiled($viewPath, $src);
                return $this->includeIsolated($compiledPath, $ctx, $print);
            }
            // DEV fallback (temp file)
            $compiled = $this->compile($src);
            $tmp = $this->writeTemp($compiled);
            try {
                return $this->includeIsolated($tmp, $ctx, $print);
            } finally {
                @unlink($tmp);
            }
        }

        return $this->includePhpIsolated($viewPath, $ctx, $print);
    }

    /* ---------- Detectores ---------- */

    private function isFastTemplate(string $path): bool
    {
        return $this->startsWithBolt($path) || $this->endsWith($path, '.fast.php');
    }

    private function startsWithBolt(string $path): bool
    {
        $base = basename($path);
        return substr($base, 0, strlen("⚡")) === "⚡";
    }

    private function endsWith(string $s, string $suffix): bool
    {
        $len = strlen($suffix);
        if ($len === 0) return true;
        return substr($s, -$len) === $suffix;
    }

    private function shouldCompile(string $src): bool
    {
        $plain = $this->stripPhpBlocks($src);
        return (bool) preg_match('/@component\s*\(|@if\s*\(|@elseif\s*\(|@foreach\s*\(|\{\{/', $plain);
    }

    private function stripPhpBlocks(string $src): string
    {
        $out = '';
        foreach ($this->splitPhpSegments($src) as [$isPhp, $chunk]) {
            if (!$isPhp) $out .= $chunk;
        }
        return $out;
    }

    private function splitPhpSegments(string $src): array
    {
        $segments = [];
        $len = strlen($src);
        $i = 0;
        while ($i < $len) {
            $openPos = stripos($src, '<?', $i);
            if ($openPos === false) {
                $segments[] = [false, substr($src, $i)];
                break;
            }
            if ($openPos > $i) {
                $segments[] = [false, substr($src, $i, $openPos - $i)];
            }
            $closePos = strpos($src, '?>', $openPos + 2);
            if ($closePos === false) {
                $segments[] = [true, substr($src, $openPos)];
                break;
            }
            $segments[] = [true, substr($src, $openPos, $closePos - $openPos + 2)];
            $i = $closePos + 2;
        }
        return $segments;
    }

    /* ---------- Compilação ---------- */

    public function compile(string $src): string
    {
        // 1) Componentes primeiro
        $src = $this->compileComponentBlocks($src);
        $src = $this->compileComponentInline($src);

        // 2) Diretivas de controle
        $src = $this->compileBalancedDirective($src, '@if',      'if');
        $src = $this->compileBalancedDirective($src, '@elseif',  'elseif');
        $src = $this->compileBalancedDirective($src, '@foreach', 'foreach');
        $src = preg_replace('/@else\b/',        '<?php else: ?>',        $src);
        $src = preg_replace('/@endif\b/',       '<?php endif; ?>',       $src);
        $src = preg_replace('/@endforeach\b/',  '<?php endforeach; ?>',  $src);

        // 3) {{ expr }} apenas fora de blocos PHP (funciona mesmo dentro de aspas do HTML)
        $src = $this->compileCurlyEchoNonPhp($src);

        return $src;
    }

    private function compileCurlyEchoNonPhp(string $src): string
    {
        $out = '';
        foreach ($this->splitPhpSegments($src) as [$isPhp, $chunk]) {
            if ($isPhp) {
                $out .= $chunk;
            } else {
                $out .= preg_replace_callback('/\{\{\s*(.+?)\s*\}\}/s', function ($m) {
                    return '<?=' . ComponentEngine::class . '::e(' . $m[1] . ') ?>';
                }, $chunk);
            }
        }
        return $out;
    }

    private function compileBalancedDirective(string $src, string $atKeyword, string $phpKeyword): string
    {
        $out = '';
        $i = 0; $len = strlen($src);

        while ($i < $len) {
            $pos = strpos($src, $atKeyword, $i);
            if ($pos === false) { $out .= substr($src, $i); break; }

            $out .= substr($src, $i, $pos - $i);

            $j = $pos + strlen($atKeyword);
            while ($j < $len && ctype_space($src[$j])) $j++;
            if ($j >= $len || $src[$j] !== '(') { $out .= $src[$pos]; $i = $pos + 1; continue; }

            $p = $j + 1; $depth = 1; $expr = '';
            while ($p < $len && $depth > 0) {
                $ch = $src[$p];
                if ($ch === '(') $depth++;
                elseif ($ch === ')') $depth--;
                if ($depth > 0) $expr .= $ch;
                $p++;
            }
            if ($depth !== 0) { $out .= substr($src, $pos, $p - $pos); $i = $p; continue; }

            $out .= "<?php {$phpKeyword} ({$expr}): ?>";
            $i = $p;
        }
        return $out;
    }

    private function compileComponentBlocks(string $src): string
    {
        $out = '';
        $i = 0; $len = strlen($src);

        while ($i < $len) {
            $pos = strpos($src, '@component(', $i);
            if ($pos === false) { $out .= substr($src, $i); break; }

            $out .= substr($src, $i, $pos - $i);

            [$namePhp, $argsPhp, $headerEnd] = $this->parseComponentHeader($src, $pos);
            [$inner, $blockEnd] = $this->collectUntilMatchingEndcomponent($src, $headerEnd);

            $innerCompiled = $this->compile($inner);

            $out .= "<?php ob_start(); ?>";
            $out .= $innerCompiled;
            $out .= "<?php \$__slot = ob_get_clean(); "
                  . "\$__d = (array)($argsPhp); "
                  . "\$__d['slot'] = \$__d['slot'] ?? \$__slot; "
                  . "\\FastRuntime::engine()->render($namePhp, \$__d, true); ?>";

            $i = $blockEnd;
        }

        return $out;
    }

    private function compileComponentInline(string $src): string
    {
        return preg_replace_callback(
            '/@component\(\s*(["\'])([^"\']+)\1\s*(?:,\s*(.+?))?\s*\)/s',
            function ($m) {
                $namePhp = var_export($m[2], true);
                $argsPhp = isset($m[3]) ? $m[3] : '[]';
                return "<?php \$__d = (array)($argsPhp); "
                     . "\$__d['slot'] = \$__d['slot'] ?? ''; "
                     . "\\FastRuntime::engine()->render($namePhp, \$__d, true); ?>";
            },
            $src
        );
    }

    private function parseComponentHeader(string $src, int $pos): array
    {
        $open = $pos + strlen('@component');
        if (!isset($src[$open]) || $src[$open] !== '(') {
            throw new RuntimeException('Syntax error after @component');
        }

        $p = $open + 1; $depth = 1; $argsStr = ''; $len = strlen($src);
        while ($p < $len && $depth > 0) {
            $ch = $src[$p];
            if ($ch === '(') $depth++;
            if ($ch === ')') $depth--;
            if ($depth > 0) $argsStr .= $ch;
            $p++;
        }
        $headerEnd = $p;

        if (!preg_match('/^\s*(["\'])([^"\']+)\1\s*(?:,\s*(.+))?$/s', $argsStr, $m)) {
            throw new RuntimeException('Invalid @component(...) header');
        }
        $namePhp = var_export($m[2], true);
        $argsPhp = isset($m[3]) ? $m[3] : '[]';

        return [$namePhp, $argsPhp, $headerEnd];
    }

    private function collectUntilMatchingEndcomponent(string $src, int $start): array
    {
        $p = $start; $depth = 1; $inner = ''; $len = strlen($src);

        while ($p < $len) {
            $nextOpen  = strpos($src, '@component(', $p);
            $nextClose = strpos($src, '@endcomponent', $p);

            if ($nextClose === false) throw new RuntimeException('Missing @endcomponent');

            if ($nextOpen !== false && $nextOpen < $nextClose) {
                $inner .= substr($src, $p, $nextOpen - $p);
                [, , $headerEnd2] = $this->parseComponentHeader($src, $nextOpen);
                $inner .= substr($src, $nextOpen, $headerEnd2 - $nextOpen);
                $p = $headerEnd2;
                $depth++;
            } else {
                $depth--;
                if ($depth === 0) {
                    $inner .= substr($src, $p, $nextClose - $p);
                    $blockEnd = $nextClose + strlen('@endcomponent');
                    return [$inner, $blockEnd];
                }
                $inner .= substr($src, $p, ($nextClose + strlen('@endcomponent')) - $p);
                $p = $nextClose + strlen('@endcomponent');
            }
        }
        throw new RuntimeException('Unbalanced @component/@endcomponent');
    }

    /* ---------- Cache persistente ---------- */

    private function ensureCompiled(string $viewPath, string $src): string
    {
        $dir = rtrim($this->cacheDir ?? '', "/\\");
        if ($dir === '') {
            throw new RuntimeException('cacheDir não configurado.');
        }
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }

        $key = sha1(realpath($viewPath) ?: $viewPath);
        $compiledPath = $dir . DIRECTORY_SEPARATOR . $key . '.php';

        $srcMtime = @filemtime($viewPath) ?: time();
        $needRecompile = !is_file($compiledPath) || (@filemtime($compiledPath) ?: 0) < $srcMtime;

        if ($needRecompile) {
            $php = $this->compile($src);
            $tmp = $compiledPath . '.' . getmypid() . '.tmp';
            file_put_contents($tmp, $php, LOCK_EX);
            @rename($tmp, $compiledPath);
            @chmod($compiledPath, 0644);
        }

        return $compiledPath;
    }

    /* ---------- Includes isolados ---------- */

    private function includePhpIsolated(string $file, array $ctx, bool $print): ?string
    {
        if (!is_file($file)) throw new RuntimeException("View not found: $file");
        $runner = static function (string $__file, array $__ctx, bool $print) {
            if (!empty($__ctx)) extract($__ctx, EXTR_SKIP);
            ob_start();
            include $__file;
            $html = ob_get_clean();
            if ($print) { echo $html; return null; }
            return $html;
        };
        return $runner($file, $ctx, $print);
    }

    private function includeIsolated(string $__compiledFile, array $__ctx, bool $print): ?string
    {
        $runner = static function (string $__compiledFile, array $__ctx, bool $print) {
            if (!empty($__ctx)) extract($__ctx, EXTR_SKIP);
            ob_start();
            include $__compiledFile;
            $html = ob_get_clean();
            if ($print) { echo $html; return null; }
            return $html;
        };
        return $runner($__compiledFile, $__ctx, $print);
    }

    private function writeTemp(string $php): string
    {
        $tmp = tempnam(sys_get_temp_dir(), 'fast_');
        file_put_contents($tmp, $php);
        $new = $tmp . '.php';
        @rename($tmp, $new);
        return is_file($new) ? $new : $tmp;
    }
}
