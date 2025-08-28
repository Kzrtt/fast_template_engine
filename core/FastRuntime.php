<?php
final class FastRuntime
{
    private static ?ComponentEngine $engine = null;

    public static function boot(ComponentEngine $engine): void
    {
        self::$engine = $engine;
    }

    public static function engine(): ComponentEngine
    {
        if (!self::$engine) {
            throw new RuntimeException('FastRuntime: engine não inicializado.');
        }
        return self::$engine;
    }
}
