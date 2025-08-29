<?php
$user = ['nome' => 'Kurt', 'role' => 'Sistemas de Informação', 'xp' => 3];
$stats = ['todos' => 5, 'done' => 2, 'pending' => 3];
$flash = 'Bem-vindo ao demo do Fast Templates ⚡';
?>
<style>
  body{font:15px/1.45 system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Arial;margin:0;background:#0f172a;color:#e2e8f0}
  .wrap{max-width:920px;margin:40px auto;padding:24px;background:#111827;border:1px solid #1f2937;border-radius:16px}
  h1{margin:0 0 6px 0;font-size:28px}
  .muted{color:#94a3b8}
  .cards{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin:20px 0}
  .card{padding:14px;border-radius:12px;background:#0b1220;border:1px solid #1f2937}
  .nav{display:flex;gap:10px;flex-wrap:wrap;margin-top:18px}
  .btn{display:inline-flex;align-items:center;gap:.5rem;border-radius:10px;padding:.6rem .95rem;border:1px solid #334155;text-decoration:none;color:#e2e8f0}
  .btn:hover{background:#0b1220}
  .btn--primary{background:#0ea5e9;border-color:#0ea5e9;color:#0b1220}
  .tag{display:inline-block;background:#0b1220;border:1px solid #334155;color:#93c5fd;border-radius:999px;padding:.25rem .6rem;font-size:12px}
</style>

<div class="wrap">
  <h1>Olá, <?=ComponentEngine::e($user['nome']) ?></h1>
  <p class="muted"><?=ComponentEngine::e($flash) ?></p>

  <div class="cards">
    <div class="card"><b>Total</b><br><span class="tag"><?=ComponentEngine::e($stats['todos']) ?> itens</span></div>
    <div class="card"><b>Concluídos</b><br><span class="tag"><?=ComponentEngine::e($stats['done']) ?></span></div>
    <div class="card"><b>Pendentes</b><br><span class="tag"><?=ComponentEngine::e($stats['pending']) ?></span></div>
  </div>

  <div class="nav">
    <a class="btn" href="todos">Abrir To-Do List</a>
    <a class="btn" href="todos/new">Novo To-Do</a>
    <a class="btn" href="about">Sobre o demo</a>
  </div>
</div>
