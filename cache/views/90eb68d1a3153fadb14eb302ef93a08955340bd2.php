<?php
// --- MOCK / CONTROLLERZINHO INLINE ---
// se veio POST, "salvamos" (fake) e mostramos um flash.
$isPost   = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
$title    = trim($_POST['title'] ?? '');
$due      = $_POST['due'] ?? date('Y-m-d', strtotime('+3 days'));

$errors   = [];
if ($isPost) {
  if ($title === '')     $errors[] = 'Título é obrigatório.';
  if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $due)) $errors[] = 'Data inválida.';
}

$created  = $isPost && empty($errors);
$defaults = ['title' => $title, 'due' => $due];
?>
<style>
  body{font:15px/1.45 system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Arial;margin:0;background:#0f172a;color:#e2e8f0}
  .wrap{max-width:720px;margin:40px auto;padding:24px;background:#111827;border:1px solid #1f2937;border-radius:16px}
  h1{margin:0 0 10px 0}
  .muted{color:#94a3b8}
  label{display:block;margin:12px 0 6px 0}
  input[type=text],input[type=date]{width:100%;padding:.6rem .7rem;border-radius:10px;border:1px solid #334155;background:#0b1220;color:#e2e8f0}
  .row{display:flex;gap:10px}
  .btn{display:inline-flex;align-items:center;gap:.5rem;border-radius:10px;padding:.55rem .9rem;border:1px solid #334155;text-decoration:none;color:#e2e8f0}
  .btn:hover{background:#0b1220}
  .btn--ghost{background:transparent}
  .alert{padding:12px 14px;border-radius:10px;margin:10px 0;border:1px solid #334155;background:#0b1220}
  .alert.ok{border-color:#22c55e33;color:#86efac}
  .alert.err{border-color:#f8717133;color:#fecaca}
  .stack{display:flex;gap:8px;flex-wrap:wrap;margin-top:14px}
</style>

<div class="wrap">
  <h1>Novo To-Do</h1>
  <p class="muted">Preencha os campos e clique em salvar. Sem back-end real — é só demo ⚡.</p>

  <?php if ($created): ?>
    <div class="alert ok">
      To-Do criado com sucesso!<br>
      <b>Título:</b> <?=ComponentEngine::e($defaults['title']) ?><br>
      <b>Vencimento:</b> <?=ComponentEngine::e($defaults['due']) ?>
    </div>
    <div class="stack">
      <a class="btn" href="todos">Voltar à lista</a>
      <a class="btn btn--ghost" href="todos/new">Criar outro</a>
      <a class="btn btn--ghost" href="/fast_template_engine">Home</a>
    </div>
  <?php else: ?>
    <?php if (!empty($errors)): ?>
      <div class="alert err">
        <b>Ops:</b>
        <ul style="margin:6px 0 0 18px">
          <?php foreach ($errors as $e): ?>
            <li><?=ComponentEngine::e($e) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" action="todos/new" novalidate>
      <label for="t">Título</label>
      <input id="t" name="title" type="text" value="<?=ComponentEngine::e($defaults['title']) ?>" placeholder="Estudar PHP">

      <div class="row">
        <div style="flex:1">
          <label for="d">Vencimento</label>
          <input id="d" name="due" type="date" value="<?=ComponentEngine::e($defaults['due']) ?>">
        </div>
        <div style="flex:1;display:flex;align-items:flex-end;gap:10px">
          <?php ob_start(); ?> <?php $__slot = ob_get_clean(); $__d = (array)(['name'=>'salvar']); $__d['slot'] = $__d['slot'] ?? $__slot; \FastRuntime::engine()->render('button', $__d, true); ?>
          <?php ob_start(); ?> <?php $__slot = ob_get_clean(); $__d = (array)(['name'=>'voltar','href'=>'todos']); $__d['slot'] = $__d['slot'] ?? $__slot; \FastRuntime::engine()->render('button', $__d, true); ?>
        </div>
      </div>
    </form>
  <?php endif; ?>
</div>