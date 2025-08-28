# Fast Template Engine ⚡ — um “mini-Blade” para PHP puro

**Fast Template Engine** é uma versão **extremamente simplificada do Blade** para acelerar projetos em **PHP puro**, sem framework. Você ganha:

- `{{ }}` para interpolação com escape
- Diretivas: `@if/@elseif/@else/@endif`, `@foreach/@endforeach`
- Componentes: `@component('nome', [props]) ... @endcomponent`
- Convenções de view: arquivos **`⚡*.php`** (raio no nome) e **`*.fast.php`**
- Compilação/transpilação leve para PHP nativo via **middleware** (`auto_prepend_file`)

> Objetivo: pragmático, minimalista e fácil de plugar em XAMPP/LAMP/FPM.

---

## Arquitetura (pasta `core/`)

### `core/ComponentEngine.php`
- Motor de **componentes** (ex.: `components/button.php`).
- API: `render($name, array $data = [], bool $print = true)`.
- Isola escopo; helpers embutidos:
  - `ComponentEngine::e($v)` — escape HTML
  - `ComponentEngine::attrs($arr)` — converte array em atributos HTML
- Fluxo de uso: a diretiva `@component` monta **payload** (props + `slot`) e chama `render()`.

### `core/TemplateEngine.php`
- Compila **`.fast.php`** e **`⚡*.php`** para PHP puro.
- Regras de transpilação:
  - `{{ $expr }}` → `<?= htmlspecialchars(..., ENT_QUOTES, 'UTF-8') ?>`
  - Blocos: `@if/@elseif/@else/@endif`, `@foreach/@endforeach`
  - Componentes: `@component('x', [...]) ... @endcomponent`
- Cache por arquivo com invalidação por `filemtime()`. Em dev recompila quando a view muda; em prod, combine com OPcache.

### `core/FastRuntime.php`
- Utilitários de runtime (resolução de paths, acesso à engine, etc.).

### `core/fast_middleware.php`
- Arquivo “sempre carregado” via `auto_prepend_file`, garantindo que **toda request** inicialize o runtime antes de executar a view alvo.
