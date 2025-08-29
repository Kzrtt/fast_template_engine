<?php
// MOCK
$title = ucfirst('teste');
?>
<style>
  body{font:15px/1.45 system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Arial;margin:0;background:#0f172a;color:#e2e8f0}
  .wrap{max-width:740px;margin:40px auto;padding:24px;background:#111827;border:1px solid #1f2937;border-radius:16px}
  .btn{display:inline-flex;align-items:center;gap:.5rem;border-radius:12px;padding:.55rem .9rem;border:1px solid #334155;color:#e2e8f0;text-decoration:none}
  .btn:hover{background:#0b1220}
</style>

<div class="wrap">
  <h1><?=ComponentEngine::e($title) ?></h1>
  <p>Página MFC: pasta <code>⚡teste</code> com <code>teste.fast.php</code> e <code>teste.js</code>.</p>

  <?php ob_start(); ?> Voltar à Home <?php $__slot = ob_get_clean(); $__d = (array)(['href' => '/', 'variant' => 'ghost']); $__d['slot'] = $__d['slot'] ?? $__slot; \FastRuntime::engine()->render('button', $__d, true); ?>
</div>

<script src="/views/⚡teste/teste.js" defer></script>