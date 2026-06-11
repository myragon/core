<?php

namespace Myragon\Core;

use RuntimeException;

abstract class Facade
{
    /**
     * @var array<string, object> Resolved service instances
     */
    protected static array $resolvedInstances = [];

    /**
     * Get the registered name of the component.
     */
    abstract protected static function getFacadeAccessor(): string;

    /**
     * Bind a concrete instance to the facade accessor key.
     */
    public static function setFacadeInstance(string $name, object $instance): void
    {
        self::$resolvedInstances[$name] = $instance;
    }

    /**
     * Handle dynamic, static calls to the object.
     *
     * @param string $method
     * @param array<int|string,mixed> $args
     *
     * @return mixed
     */
    public static function __callStatic(string $method, array $args): mixed
    {
        $accessor = static::getFacadeAccessor();
        $instance = self::$resolvedInstances[$accessor] ?? null;

        if (!$instance) {
            throw new RuntimeException("Facade dynamic resolution failed for key: {$accessor}");
        }

        return $instance->$method(...$args);
    }
}
