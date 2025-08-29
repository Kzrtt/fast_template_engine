<?php
$todos = [
  ['id'=>1,'title'=>'Estudar PHP', 'done'=>true,  'due'=>'2025-09-01'],
  ['id'=>2,'title'=>'Implementar TemplateEngine', 'done'=>false,'due'=>'2025-09-03'],
  ['id'=>3,'title'=>'Refatorar ComponentEngine', 'done'=>false,'due'=>'2025-09-05'],
  ['id'=>4,'title'=>'Documentar .htaccess', 'done'=>true, 'due'=>'2025-08-28'],
  ['id'=>5,'title'=>'Demo com ⚡ e .fast.php', 'done'=>false,'due'=>'2025-08-30'],
];
?>
<style>
  body{font:15px/1.45 system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Arial;margin:0;background:#0f172a;color:#e2e8f0}
  .wrap{max-width:920px;margin:40px auto;padding:24px;background:#111827;border:1px solid #1f2937;border-radius:16px}
  .top{display:flex;justify-content:space-between;align-items:center;gap:12px}
  .muted{color:#94a3b8}
  table{width:100%;border-collapse:separate;border-spacing:0 8px;margin-top:16px}
  tr{background:#0b1220}
  th,td{padding:12px 14px}
  th{font-weight:600;color:#cbd5e1;text-align:left}
  td:first-child,th:first-child{border-radius:8px 0 0 8px}
  td:last-child,th:last-child{border-radius:0 8px 8px 0}
  .badge{padding:.2rem .55rem;border-radius:999px;border:1px solid #334155;font-size:12px}
  .ok{color:#22c55e;border-color:#22c55e33}
  .warn{color:#fbbf24;border-color:#fbbf2433}
  .btn{display:inline-flex;align-items:center;gap:.5rem;border-radius:10px;padding:.45rem .8rem;border:1px solid #334155;text-decoration:none;color:#e2e8f0}
  .btn:hover{background:#0b1220}
  .btn--primary{background:#0ea5e9;border-color:#0ea5e9;color:#0b1220}
</style>

<div class="wrap">
  <div class="top">
    <div>
      <h1>To-Do List</h1>
      <div class="muted">CRUDzinho fake só pra showcase</div>
    </div>
    <div style="display:flex;gap:8px">
      <a class="btn" href="/fast_template_engine">Home</a>
      <a class="btn" href="todos/new">Novo</a>
    </div>
  </div>

  <table>
    <thead>
      <tr><th>ID</th><th>Título</th><th>Vencimento</th><th>Status</th><th>Ações</th></tr>
    </thead>
    <tbody>
      <?php foreach ($todos as $t): ?>
        <tr>
          <td><?=ComponentEngine::e($t['id']) ?></td>
          <td><?=ComponentEngine::e($t['title']) ?></td>
          <td><?=ComponentEngine::e($t['due']) ?></td>
          <td>
            <?php if ($t['done']): ?>
              <span class="badge ok">Concluído</span>
            <?php elseif (!$t['done'] && strtotime($t['due']) < time()): ?>
              <span class="badge warn">Atrasado</span>
            <?php else: ?>
              <span class="badge">Pendente</span>
            <?php endif; ?>
          </td>
          <td>
            <a class="btn" href="todos/show?id=<?=ComponentEngine::e($t['id']) ?>">Ver</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
