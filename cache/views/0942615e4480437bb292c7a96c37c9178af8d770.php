<?php
$all = [
  1 => ['id'=>1,'title'=>'Estudar PHP','notes'=>'Focar em OOP e SPL','done'=>true,'due'=>'2025-09-01'],
  2 => ['id'=>2,'title'=>'Implementar TemplateEngine','notes'=>'@if/@foreach/@component','done'=>false,'due'=>'2025-09-03'],
  3 => ['id'=>3,'title'=>'Refatorar ComponentEngine','notes'=>'aceitar href, slot, attrs','done'=>false,'due'=>'2025-09-05'],
  4 => ['id'=>4,'title'=>'Documentar .htaccess','notes'=>'rotas com ⚡ + .fast.php','done'=>true,'due'=>'2025-08-28'],
  5 => ['id'=>5,'title'=>'Demo com ⚡ e .fast.php','notes'=>'cinco telas, navegação','done'=>false,'due'=>'2025-08-30'],
];
$id = isset($_GET['id']) ? (int)$_GET['id'] : 1;
$todo = $all[$id] ?? reset($all);
?>
<style>
  body{font:15px/1.45 system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Arial;margin:0;background:#0f172a;color:#e2e8f0}
  .wrap{max-width:720px;margin:40px auto;padding:24px;background:#111827;border:1px solid #1f2937;border-radius:16px}
  .muted{color:#94a3b8}
  .badge{padding:.2rem .55rem;border-radius:999px;border:1px solid #334155;font-size:12px}
  .ok{color:#22c55e;border-color:#22c55e33}
  .warn{color:#fbbf24;border-color:#fbbf2433}
  .btn{display:inline-flex;align-items:center;gap:.5rem;border-radius:10px;padding:.45rem .8rem;border:1px solid #334155;text-decoration:none;color:#e2e8f0}
  .btn:hover{background:#0b1220}
</style>

<div class="wrap">
  <h1>#<?=ComponentEngine::e($todo['id']) ?> — <?=ComponentEngine::e($todo['title']) ?></h1>
  <p class="muted"><?=ComponentEngine::e($todo['notes']) ?></p>
  <p>
    <?php if ($todo['done']): ?>
      <span class="badge ok">Concluído</span>
    <?php elseif (strtotime($todo['due']) < time()): ?>
      <span class="badge warn">Atrasado</span>
    <?php else: ?>
      <span class="badge">Pendente</span>
    <?php endif; ?>
    &nbsp;&nbsp;Vence em: <b><?=ComponentEngine::e($todo['due']) ?></b>
  </p>

  <div style="display:flex;gap:8px;margin-top:12px">
    <a class="btn" href="todos">Voltar</a>
    <?php ob_start(); ?><?php $__slot = ob_get_clean(); $__d = (array)(['name'=>'editar']); $__d['slot'] = $__d['slot'] ?? $__slot; \FastRuntime::engine()->render('button', $__d, true); ?>
  </div>
</div>
