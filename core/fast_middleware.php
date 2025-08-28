<?php
if (defined('FAST_MIDDLEWARE_RUNNING')) return;
define('FAST_MIDDLEWARE_RUNNING', 1);

/* Paths sólidos */
$HERE          = realpath(__DIR__) ?: __DIR__;   // .../core
$PROJECT_ROOT  = dirname($HERE);                 // raiz do projeto

$DS   = DIRECTORY_SEPARATOR;
$join = static function (...$parts) use ($DS) {
    return preg_replace('#[\\/]+#', $DS, implode($DS, array_map(static fn($p)=>trim($p, "/\\ "), $parts)));
};

$CORE        = $HERE;
$COMPONENTS  = $join($PROJECT_ROOT, 'components');
$VIEWS_DIR   = $join($PROJECT_ROOT, 'views');

/* Engines + runtime */
require_once $join($CORE, 'ComponentEngine.php');
require_once $join($CORE, 'TemplateEngine.php');
require_once $join($CORE, 'FastRuntime.php');

/* Script principal */
$script = $_SERVER['SCRIPT_FILENAME'] ?? null;
if (!$script) return;
$real = realpath($script);
if ($real === false || $real === __FILE__) return;

/* (Opcional) só processa views */
$viewsRoot   = realpath($VIEWS_DIR);
$underViews  = $viewsRoot && strncmp($real, $viewsRoot, strlen($viewsRoot)) === 0;
if (!$underViews) return;

/* Boot runtime */
$engine = new ComponentEngine($COMPONENTS);
FastRuntime::boot($engine);
$tpl = new TemplateEngine($engine, null);

/* Regras: raio OU .fast.php OU diretivas fora de PHP */
$base           = basename($real);
$startsWithBolt = substr($base, 0, strlen("⚡")) === "⚡";
$endsWithFast   = substr($real, -strlen('.fast.php')) === '.fast.php';

$src = @file_get_contents($real);
if ($src === false) return;

$plain         = preg_replace('/<\?(?:php|=)?[\s\S]*?\?>/i', '', $src);
$hasDirectives = (bool) preg_match('/@component\s*\(|@if\s*\(|@elseif\s*\(|@foreach\s*\(|\{\{/', $plain);

if (!($startsWithBolt || $endsWithFast || $hasDirectives)) {
    return; // sem compile → segue normal
}

/* Compila + inclui temp */
$compiled = $tpl->compile($src);
$tmp      = tempnam(sys_get_temp_dir(), 'fast_');
file_put_contents($tmp, $compiled);
$phpTmp   = $tmp . '.php';
@rename($tmp, $phpTmp);
include $phpTmp;
@unlink($phpTmp);
exit;
