<?php
// core/Components.php
require_once __DIR__.'/ComponentEngine.php';

final class Components
{
    private static ?ComponentEngine $engine = null;

    private static function engine(): ComponentEngine
    {
        if (!self::$engine) {
            self::$engine = new ComponentEngine(__DIR__ . '/../components');
        }
        return self::$engine;
    }

    // Exemplo: modal que recebe nome, cpf e data.
    public static function modal(string $nome, string $cpf, string $data, array $options = []): void
    {
        // Você pode adicionar defaults (id, título, etc.)
        $payload = array_merge([
            'id'    => 'modal-basic',
            'title' => 'Dados do usuário',
            'nome'  => $nome,
            'cpf'   => $cpf,
            'data'  => $data,
        ], $options);

        self::engine()->render('modal', $payload, true);
    }

    public static function button(string $label, array $opts = []): void
    {
        $payload = array_merge([
            'id'         => null,
            'name'       => null,
            'value'      => null,
            'type'       => 'button',
            'href'       => null,
            'variant'    => 'primary',
            'size'       => 'md',
            'block'      => false,
            'disabled'   => false,
            'loading'    => false,
            'prefix'     => null,
            'suffix'     => null,
            'onclick'    => null,
            'aria_label' => null,
            'extra_attrs'=> [],
            'label'      => $label,
        ], $opts);

        self::engine()->render('button', $payload);
    }

    // Se quiser outro componente depois:
    // public static function cardUsuario(array $usuario): void { self::engine()->render('card-usuario', ['usuario' => $usuario]); }
}
