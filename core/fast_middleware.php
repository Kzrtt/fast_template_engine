<?php
// core/fast_middleware.php
if (defined('FAST_MIDDLEWARE_RUNNING')) return;
define('FAST_MIDDLEWARE_RUNNING', 1);

/* Paths */
$HERE         = realpath(__DIR__) ?: __DIR__;      // .../core
$PROJECT_ROOT = dirname($HERE);
$DS           = DIRECTORY_SEPARATOR;
$join = static function (...$parts) use ($DS) {
    return preg_replace('#[\\/]+#', $DS, implode($DS, array_map(static fn($p)=>trim($p, "/\\ "), $parts)));
};

$CORE        = $HERE;
$COMPONENTS  = $join($PROJECT_ROOT, 'components');
$VIEWS_DIR   = $join($PROJECT_ROOT, 'views');
$CACHE_DIR   = $join($PROJECT_ROOT, 'cache', 'views');  // cache persistente

require_once $join($CORE, 'ComponentEngine.php');
require_once $join($CORE, 'TemplateEngine.php');
require_once $join($CORE, 'FastRuntime.php');

/* Script alvo desta request (após rewrite) */
$script = $_SERVER['SCRIPT_FILENAME'] ?? null;
if (!$script) return;
$real = realpath($script);
if ($real === false || $real === __FILE__) return;

/* Só processa arquivos dentro de /views */
$viewsRoot  = realpath($VIEWS_DIR);
$underViews = $viewsRoot && strncmp($real, $viewsRoot, strlen($viewsRoot)) === 0;
if (!$underViews) return;

/* Boot engines */
$engine = new ComponentEngine($COMPONENTS);
FastRuntime::boot($engine);
$tpl = new TemplateEngine($engine, $CACHE_DIR);

/* Lê a view */
$src = @file_get_contents($real);
if ($src === false) return;

/* Heurística: compila se ⚡ OU .fast.php OU se houver diretivas fora de PHP */
$base           = basename($real);
$startsWithBolt = substr($base, 0, strlen("⚡")) === "⚡";
$endsWithFast   = substr($real, -strlen('.fast.php')) === '.fast.php';
$plain          = preg_replace('/<\?(?:php|=)?[\s\S]*?\?>/i', '', $src);
$hasDirectives  = (bool) preg_match('/@component\s*\(|@if\s*\(|@elseif\s*\(|@foreach\s*\(|\{\{/', $plain);

if ($startsWithBolt || $endsWithFast || $hasDirectives) {
    $tpl->renderAuto($real, [], true);  // usa cacheDir persistente
    exit;
}

// Sem diretivas? Deixa o PHP executar o arquivo original
return;
