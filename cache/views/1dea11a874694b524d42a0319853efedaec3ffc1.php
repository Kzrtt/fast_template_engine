<?php
$stack = [
  'Router' => '.htaccess + mod_rewrite',
  'Templates' => 'FastEngine: {{ }}, @if/@elseif/@foreach, @component',
  'Components' => 'button, (facilmente extensível)',
  'Build' => 'php fast <path> cria ⚡*.fast.php',
];
$tips = [
  'Use OPcache em produção',
  'Cachear compilado por filemtime() é game-changer',
  'Salvar .htaccess como UTF-8 (sem BOM) ajuda com Unicode',
];
?>
<style>
  body{font:15px/1.45 system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Arial;margin:0;background:#0f172a;color:#e2e8f0}
  .wrap{max-width:920px;margin:40px auto;padding:24px;background:#111827;border:1px solid #1f2937;border-radius:16px}
  .grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}
  .card{padding:14px;border-radius:12px;background:#0b1220;border:1px solid #1f2937}
  .btn{display:inline-flex;align-items:center;gap:.5rem;border-radius:10px;padding:.55rem .9rem;border:1px solid #334155;text-decoration:none;color:#e2e8f0}
  .btn:hover{background:#0b1220}
</style>

<div class="wrap">
  <h1>Sobre o Demo</h1>
  <div class="grid">
    <div class="card">
      <h3>Stack</h3>
      <ul>
        <?php foreach ($stack as $k => $v): ?>
          <li><b><?=ComponentEngine::e($k) ?>:</b> <?=ComponentEngine::e($v) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="card">
      <h3>Dicas</h3>
      <ul>
        <?php foreach ($tips as $t): ?>
          <li><?=ComponentEngine::e($t) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>

  <div style="margin-top:14px;display:flex;gap:10px">
    <a class="btn" href="/fast_template_engine">Home</a>
    <a class="btn" href="todos">To-Dos</a>
  </div>
</div>
