<?php
/** @var array $__data__ */
$e     = fn($v)       => ComponentEngine::e($v);
$attrs = fn(array $a) => ComponentEngine::attrs($a);

/* -------- props -------- */
$name     = $__data__['name']     ?? null;
$label    = $__data__['label']    ?? null;
$href     = $__data__['href']     ?? null;
$target   = $__data__['target']   ?? null;
$rel      = $__data__['rel']      ?? null;
$variant  = $__data__['variant']  ?? 'ghost';   // ghost|primary|danger
$size     = $__data__['size']     ?? 'md';      // sm|md|lg
$block    = !empty($__data__['block']);
$disabled = !empty($__data__['disabled']);
$type     = $__data__['type']     ?? 'button';
$id       = $__data__['id']       ?? null;
$slot     = $__data__['slot']     ?? '';

/* label default a partir do name */
if ($label === null) {
  $base  = $name ? preg_replace('/[_\-]+/', ' ', trim($name)) : 'OK';
  $base  = $base === '' ? 'OK' : $base;
  $label = function_exists('mb_convert_case')
    ? mb_convert_case($base, MB_CASE_TITLE, 'UTF-8')
    : ucwords(strtolower($base));
}

/* -------- normalizador de URL (evita duplicar /fast_template_engine) -------- */
if (!function_exists('__fast_resolve_href')) {
  function __fast_resolve_href(?string $href): ?string {
    if ($href === null || $href === '') return null;

    // http(s)://, //cdn..., #ancora, javascript:  -> devolve como veio
    if (preg_match('~^(?:[a-z]+:)?//~i', $href)) return $href;
    if ($href[0] === '#' || strncasecmp($href, 'javascript:', 11) === 0) return $href;

    // base do projeto = prefixo antes de /views/ no SCRIPT_NAME
    $sn   = $_SERVER['SCRIPT_NAME'] ?? '';
    $pos  = strpos($sn, '/views/');
    $base = ($pos !== false) ? substr($sn, 0, $pos) : rtrim(dirname($sn), '/');

    if ($href[0] === '/') {
      // se já vier com a base, não duplica
      if ($base !== '' && strncmp($href, $base . '/', strlen($base) + 1) === 0) return $href;
      return $base . $href;
    }
    return rtrim($base, '/') . '/' . ltrim($href, '/');
  }
}
$url = __fast_resolve_href($href);

/* -------- CSS isolado (classes únicas + hover por variante) -------- */
if (!defined('__FAST_BTN_CSS__')) {
  define('__FAST_BTN_CSS__', 1); ?>
  <style>
    .fast-btn{
      display:inline-flex; align-items:center; justify-content:center; gap:.5rem;
      border-radius:12px; padding:.6rem .95rem; border:1px solid #334155;
      background:transparent; color:#e2e8f0; text-decoration:none;
      cursor:pointer; user-select:none;
      transition:background-color .12s ease, border-color .12s ease, color .12s ease, transform .06s ease, box-shadow .12s ease;
    }
    .fast-btn:focus-visible{ outline:none; box-shadow:0 0 0 3px rgba(14,165,233,.35); }
    .fast-btn:active{ transform:translateY(1px); }
    .fast-btn.fast-is-block{ width:100%; }
    .fast-btn.fast-is-disabled, .fast-btn[disabled]{ opacity:.55; cursor:not-allowed; pointer-events:none; }

    /* tamanhos */
    .fast-btn--sm{ padding:.4rem .7rem; font-size:13px; }
    .fast-btn--lg{ padding:.8rem 1.2rem; font-size:16px; }

    /* variantes (com hover SEM preto no preto) */
    /* ghost = estilo dos botões das telas */
    .fast-btn--ghost{ background:transparent; border-color:#334155; color:#e2e8f0; }
    .fast-btn--ghost:hover{ background:#0b1220; border-color:#475569; color:#e2e8f0; }

    .fast-btn--primary{ background:#0ea5e9; border-color:#0ea5e9; color:#0b1220; }
    .fast-btn--primary:hover{ background:#38bdf8; border-color:#38bdf8; color:#0b1220; }

    .fast-btn--danger{ background:#dc3545; border-color:#dc3545; color:#0b1220; }
    .fast-btn--danger:hover{ background:#ef4444; border-color:#ef4444; color:#0b1220; }
  </style>
<?php }

/* -------- classes -------- */
$classes = ['fast-btn', "fast-btn--{$variant}"];
if ($size === 'sm') $classes[] = 'fast-btn--sm';
if ($size === 'lg') $classes[] = 'fast-btn--lg';
if ($block)        $classes[] = 'fast-is-block';
if ($disabled)     $classes[] = 'fast-is-disabled';
$classAttr = implode(' ', $classes);

/* -------- render -------- */
if ($url && !$disabled) {
  $a = [
    'id'     => $id,
    'class'  => $classAttr,
    'href'   => $url,
    'target' => $target,
    'rel'    => $rel,
  ];
  echo '<a' . $attrs($a) . '>' . $e($label) . '</a>';
} else {
  $btn = [
    'id'       => $id,
    'class'    => $classAttr,
    'type'     => in_array($type, ['button','submit','reset'], true) ? $type : 'button',
    'name'     => $name,
    'disabled' => $disabled ? 'disabled' : null,
  ];
  echo '<button' . $attrs($btn) . '>' . $e($label) . '</button>';
}

/* slot opcional */
if ($slot) {
  echo '<div class="fast-btn__slot">' . $slot . '</div>';
}
