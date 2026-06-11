<?php

namespace Myragon\Core\Facades;

use Myragon\Core\Facade;

/**
 * @method static \Myragon\Routing\Route get(string $uri, mixed $action)
 * @method static \Myragon\Routing\Route post(string $uri, mixed $action)
 * @method static \Myragon\Routing\Route delete(string $uri, mixed $action)
 * @method static \Myragon\Http\Response dispatch(\Myragon\Http\Request $request)
 */
class Route extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'router'; // Ключ, по которому мы зарегистрируем инстанс роутера
    }
}
